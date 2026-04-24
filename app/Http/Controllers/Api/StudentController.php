<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Borrow;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    /**
     * Dashboard : Statistiques de l'étudiant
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
 * Liste des livres (catalogue)
 */
public function catalog(Request $request)
{
    $search = $request->input('search', '');
    
    $books = \App\Models\Book::when($search, function($query, $search) {
            return $query->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
        })
        ->orderBy('title', 'asc')
        ->paginate(20);

    return response()->json([
        'success' => true,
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
        'message' => 'Mot de passe modifié avec succès',
    ]);
}
}