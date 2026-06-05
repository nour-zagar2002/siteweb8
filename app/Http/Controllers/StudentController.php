<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\BorrowRequest;
use App\Models\BookSuggestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class StudentController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        $borrows = Borrow::where('user_id', $user->id)
            ->where('status', 'active')
            ->with('book')
            ->orderBy('due_date', 'asc')
            ->get();

        $stats = [
            'active_borrows' => $borrows->count(),
            'overdue_borrows' => $borrows->filter(function ($borrow) {
                return Carbon::now()->isAfter($borrow->due_date);
            })->count(),
            'total_borrows' => Borrow::where('user_id', $user->id)->count(),
            'pending_suggestions' => BookSuggestion::where('user_id', $user->id)
                ->where('status', 'pending')
                ->count(),
        ];

        return view('student.dashboard', compact('borrows', 'stats'));
    }

    public function catalog(Request $request)
    {
        $search = $request->input('search', '');
        $category = $request->input('category', '');
        $availableOnly = $request->input('available', false);
        $favoritesOnly = $request->input('favorites', false);

        $categories = Book::select('category')
            ->distinct()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->orderBy('category', 'asc')
            ->pluck('category');

        $books = Book::with('favoritedBy')
            ->when($search, function ($query, $search) {
                return $query->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            })
            ->when($category, function ($query, $category) {
                return $query->where('category', 'like', "%{$category}%");
            })
            ->when($availableOnly, function ($query) {
                return $query->where('available', '>', 0);
            })
            ->when($favoritesOnly, function ($query) {
                return $query->whereHas('favoritedBy', function ($q) {
                    $q->where('user_id', Auth::id());
                });
            })
            ->orderBy('title', 'asc')
            ->paginate(15)
            ->appends($request->query());

        return view('student.catalog', compact('books', 'search', 'categories', 'category', 'availableOnly', 'favoritesOnly'));
    }

    public function scanQR()
    {
        return view('student.scan');
    }

    public function processQR(Request $request)
    {
        $qr_code = $request->input('qr_code');
        $book = Book::where('qr_code', $qr_code)->first();

        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Livre introuvable',
            ]);
        }

        return response()->json([
            'success' => true,
            'book' => $book,
            'available' => $book->available > 0,
        ]);
    }

    public function suggestBookForm()
    {
        return view('student.suggest-book');
    }

    public function storeSuggestion(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'nullable|string|max:50',
            'category' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'reason' => 'required|string|max:500',
        ]);

        BookSuggestion::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'author' => $validated['author'],
            'isbn' => $validated['isbn'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        return redirect()->route('student.my-suggestions')
            ->with('success', 'Votre proposition a été envoyée avec succès !');
    }

    public function mySuggestions()
    {
        $suggestions = BookSuggestion::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('student.my-suggestions', compact('suggestions'));
    }

    public function history()
    {
        $borrows = Borrow::where('user_id', Auth::id())
            ->with('book')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('student.history', compact('borrows'));
    }

    public function settings()
    {
        return view('student.settings');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->with('error', 'Mot de passe actuel incorrect');
        }

        $user->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        return back()->with('success', 'Mot de passe modifié avec succès !');
    }

    public function markSuggestionsAsRead()
    {
        session(['last_visit_suggestions_' . Auth::id() => Carbon::now()]);
        return response()->json(['success' => true]);
    }

    public function overdue()
    {
        $overdueBooks = Borrow::where('user_id', Auth::id())
            ->where('status', 'active')
            ->where('due_date', '<', Carbon::now())
            ->with('book')
            ->orderBy('due_date', 'asc')
            ->get();

        return view('student.overdue', compact('overdueBooks'));
    }

    public function checkBook(Request $request)
    {
        $validated = $request->validate([
            'qr_code' => 'required|string',
        ]);

        $book = Book::where('qr_code', $validated['qr_code'])->first();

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
                'qr_code' => $book->qr_code,
            ],
        ]);
    }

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

        $suggestion = BookSuggestion::create([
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
            'message' => 'Proposition envoyée avec succès',
            'suggestion' => $suggestion,
        ]);
    }

    public function apiMySuggestions(Request $request)
    {
        $suggestions = BookSuggestion::where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($suggestion) {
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

    public function toggleFavorite(Request $request, Book $book)
    {
        $user = $request->user();
        $isFavorited = $user->favorites()->where('book_id', $book->id)->exists();

        if ($isFavorited) {
            $user->favorites()->detach($book->id);
            $message = 'Livre retiré des favoris';
        } else {
            $user->favorites()->attach($book->id);
            $message = 'Livre ajouté aux favoris';
        }

        if (!$request->expectsJson()) {
            return back()->with('success', $message);
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'is_favorited' => !$isFavorited,
        ]);
    }

    public function requestBorrow(Request $request, Book $book)
    {
        $user = $request->user();

        if ($book->available <= 0) {
            return $this->borrowResponse($request, false, 'Ce livre n’est pas disponible pour le moment.', 422);
        }

        $activeLoans = Borrow::where('user_id', $user->id)
            ->where('status', 'active')
            ->count();

        if ($activeLoans >= 3) {
            return $this->borrowResponse($request, false, 'Vous avez atteint la limite de 3 emprunts actifs.', 422);
        }

        $alreadyBorrowed = Borrow::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->where('status', 'active')
            ->exists();

        if ($alreadyBorrowed) {
            return $this->borrowResponse($request, false, 'Vous avez déjà un emprunt actif pour ce livre.', 422);
        }

        $pendingRequest = BorrowRequest::where('user_id', $user->id)
            ->where('book_id', $book->id)
            ->where('status', 'pending')
            ->exists();

        if ($pendingRequest) {
            return $this->borrowResponse($request, false, 'Vous avez déjà une demande en attente pour ce livre.', 422);
        }

        BorrowRequest::create([
            'user_id' => $user->id,
            'book_id' => $book->id,
            'status' => 'pending',
        ]);

        return $this->borrowResponse($request, true, 'Votre demande d’emprunt a été envoyée au bibliothécaire.');
    }

    private function borrowResponse(Request $request, bool $success, string $message, int $status = 200)
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => $success,
                'message' => $message,
            ], $status);
        }

        return back()->with($success ? 'success' : 'error', $message);
    }
}