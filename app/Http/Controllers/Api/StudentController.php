<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Borrow;
use App\Models\BorrowRequest;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class StudentController extends Controller
{
    /**
     * Dashboard : Statistiques de l'Ã©tudiant
     */
    public function dashboard(Request $request)
    {
        $user = $request->user();

        // Statistiques
        $activeBorrows = Borrow::where('user_id', $user->id)
            ->where('status', 'active')
            ->count();

        $overdueBorrows = Borrow::where('user_id', $user->id)
            ->where('status', 'active')
            ->where('due_date', '<', Carbon::now())
            ->count();

        $totalBorrows = Borrow::where('user_id', $user->id)->count();

        // Emprunts en cours
        $currentBorrows = Borrow::where('user_id', $user->id)
            ->where('status', 'active')
            ->with('book')
            ->orderBy('due_date', 'asc')
            ->get()
            ->map(function ($borrow) {
                return [
                    'id' => $borrow->id,
                    'book' => [
                        'id' => $borrow->book->id,
                        'title' => $borrow->book->title,
                        'author' => $borrow->book->author,
                        'image' => $borrow->book->image ? url($borrow->book->image) : null,
                    ],
                    'borrowed_at' => $borrow->borrowed_at->format('Y-m-d'),
                    'due_date' => $borrow->due_date->format('Y-m-d'),
                    'days_remaining' => Carbon::now()->diffInDays($borrow->due_date, false),
                    'is_overdue' => Carbon::now()->isAfter($borrow->due_date),
                ];
            });

        return response()->json([
            'success' => true,
            'stats' => [
                'active_borrows' => $activeBorrows,
                'overdue_borrows' => $overdueBorrows,
                'total_borrows' => $totalBorrows,
            ],
            'current_borrows' => $currentBorrows,
        ]);
    }

    /**
     * VÃ©rifier la disponibilitÃ© d'un livre via QR Code
     */
    public function checkBook(Request $request)
    {
        $validated = $request->validate([
            'qr_code' => 'required|string',
        ]);

        $book = \App\Models\Book::where('qr_code', $validated['qr_code'])->first();

        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Livre introuvable',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'book' => [
                'id' => $book->id,
                'title' => $book->title,
                'author' => $book->author,
                'category' => $book->category,
                'isbn' => $book->isbn,
                'available' => $book->available,
                'image' => $book->image ? url($book->image) : null,
            ],
        ]);
    }

    /**
     * Liste des livres (catalogue)
     */
    public function catalog(Request $request)
    {
        $search = $request->input('search', '');
        $category = $request->input('category', '');
        
        // RÃ©cupÃ©rer toutes les catÃ©gories
        $categories = \App\Models\Book::select('category')
            ->distinct()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->orderBy('category', 'asc')
            ->pluck('category');
        
        $books = \App\Models\Book::when($search, function($query, $search) {
                return $query->where('title', 'like', "%{$search}%")
                            ->orWhere('author', 'like', "%{$search}%")
                            ->orWhere('category', 'like', "%{$search}%");
            })
            ->when($category, function($query, $category) {
                return $query->where('category', $category);
            })
            ->orderBy('title', 'asc')
            ->paginate(20);

        return response()->json([
            'success' => true,
            'categories' => $categories,
            'books' => $books->map(function($book) {
                return [
                    'id' => $book->id,
                    'title' => $book->title,
                    'author' => $book->author,
                    'category' => $book->category,
                    'isbn' => $book->isbn,
                    'available' => $book->available,
                    'image' => $book->image ? url($book->image) : null,
                ];
            }),
        ]);
    }

    /**
     * Proposer un nouveau livre
     */
    public function suggestBook(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'nullable|string|max:20',
            'publisher' => 'nullable|string|max:255',
            'category' => 'required|string|max:100',
            'justification' => 'required|string',
        ]);

        $suggestion = \App\Models\BookSuggestion::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'author' => $validated['author'],
            'isbn' => $validated['isbn'] ?? null,
            'publisher' => $validated['publisher'] ?? null,
            'category' => $validated['category'],
            'justification' => $validated['justification'],
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Proposition envoyÃ©e avec succÃ¨s',
            'suggestion' => $suggestion,
        ]);
    }

    /**
     * Liste des propositions de l'Ã©tudiant
     */
    public function mySuggestions(Request $request)
    {
        $suggestions = \App\Models\BookSuggestion::where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($suggestion) {
                return [
                    'id' => $suggestion->id,
                    'title' => $suggestion->title,
                    'author' => $suggestion->author,
                    'isbn' => $suggestion->isbn,
                    'publisher' => $suggestion->publisher,
                    'category' => $suggestion->category,
                    'justification' => $suggestion->justification,
                    'status' => $suggestion->status,
                    'created_at' => $suggestion->created_at->format('Y-m-d'),
                    'librarian_response' => $suggestion->librarian_response,
                ];
            });

        return response()->json([
            'success' => true,
            'suggestions' => $suggestions,
        ]);
    }

    /**
     * Changer le mot de passe
     */
    public function changePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8',
        ]);

        $user = $request->user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Mot de passe actuel incorrect',
            ], 400);
        }

        $user->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Mot de passe modifiÃ© avec succÃ¨s',
        ]);
    }

    /**
     * Liste des notifications de l'Ã©tudiant
     */
    public function getNotifications(Request $request)
    {
        $notifications = \App\Models\Notification::where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($notification) {
                return [
                    'id' => $notification->id,
                    'type' => $notification->type,
                    'title' => $notification->title,
                    'message' => $notification->message,
                    'is_read' => $notification->is_read,
                    'created_at' => $notification->created_at->diffForHumans(),
                ];
            });

        $unreadCount = \App\Models\Notification::where('user_id', $request->user()->id)
            ->where('is_read', false)
            ->count();

        return response()->json([
            'success' => true,
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
        ]);
    }

    /**
     * Marquer une notification comme lue
     */
    public function markAsRead(Request $request, int $id)
    {
        $notification = \App\Models\Notification::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->first();

        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => 'Notification introuvable',
            ], 404);
        }

        $notification->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Notification marquÃ©e comme lue',
        ]);
    }

    /**
     * Marquer toutes les notifications comme lues
     */
    public function markAllAsRead(Request $request)
    {
        \App\Models\Notification::where('user_id', $request->user()->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Toutes les notifications ont Ã©tÃ© marquÃ©es comme lues',
        ]);
    }
    /**
     * Demander l'emprunt d'un livre depuis l'application mobile.
     */
    public function requestBorrow(Request $request, Book $book)
    {
        $user = $request->user();

        if ($book->available <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Ce livre n’est pas disponible pour le moment.',
            ], 422);
        }

        $activeLoans = Borrow::where('user_id', $user->id)
            ->where('status', 'active')
            ->count();

        if ($activeLoans >= 3) {
            return response()->json([
                'success' => false,
                'message' => 'Vous avez atteint la limite de 3 emprunts actifs.',
            ], 422);
        }

        $alreadyBorrowed = Borrow::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->where('status', 'active')
            ->exists();

        if ($alreadyBorrowed) {
            return response()->json([
                'success' => false,
                'message' => 'Vous avez déjà un emprunt actif pour ce livre.',
            ], 422);
        }

        $pendingRequest = BorrowRequest::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->where('status', 'pending')
            ->exists();

        if ($pendingRequest) {
            return response()->json([
                'success' => false,
                'message' => 'Vous avez déjà une demande en attente pour ce livre.',
            ], 422);
        }

        BorrowRequest::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Votre demande d’emprunt a été envoyée au bibliothécaire.',
        ]);
    }
}