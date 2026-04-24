<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\BookSuggestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class StudentController extends Controller
{
    // Dashboard principal
    public function dashboard()
    {
        $user = Auth::user();
        
        // Récupérer les emprunts actifs avec indicateurs
        $borrows = Borrow::where('user_id', $user->id)
            ->where('status', 'active')
            ->with('book')
            ->orderBy('due_date', 'asc')
            ->get();

        // Statistiques
        $stats = [
            'active_borrows' => $borrows->count(),
            'overdue_borrows' => $borrows->filter(function($borrow) {
                return Carbon::now()->isAfter($borrow->due_date);
            })->count(),
            'total_borrows' => Borrow::where('user_id', $user->id)->count(),
            'pending_suggestions' => BookSuggestion::where('user_id', $user->id)
                ->where('status', 'pending')
                ->count()
        ];

        return view('student.dashboard', compact('borrows', 'stats'));
    }

    // Scanner QR
    public function scanQR()
    {
        return view('student.scan');
    }

    // Traiter le scan QR
    public function processQR(Request $request)
    {
        $qr_code = $request->input('qr_code');
        $book = Book::where('qr_code', $qr_code)->first();

        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Livre introuvable'
            ]);
        }

        return response()->json([
            'success' => true,
            'book' => $book,
            'available' => $book->available > 0
        ]);
    }

    // Formulaire proposition de livre
    public function suggestBookForm()
    {
        return view('student.suggest-book');
    }

    // Enregistrer une proposition
    public function storeSuggestion(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'nullable|string|max:50',
            'category' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'reason' => 'required|string|max:500'
        ]);

        BookSuggestion::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'author' => $validated['author'],
            'isbn' => $validated['isbn'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'reason' => $validated['reason'],
            'status' => 'pending'
        ]);

        return redirect()->route('student.my-suggestions')->with('success', 'Votre proposition a été envoyée avec succès !');
    }

    // Mes propositions
    public function mySuggestions()
    {
        $suggestions = BookSuggestion::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('student.my-suggestions', compact('suggestions'));
    }

    // Historique des emprunts
    public function history()
    {
        $borrows = Borrow::where('user_id', Auth::id())
            ->with('book')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('student.history', compact('borrows'));
    }

    // Paramètres
    public function settings()
    {
        return view('student.settings');
    }

    // Changer mot de passe
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed'
        ]);

        $user = Auth::user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->with('error', 'Mot de passe actuel incorrect');
        }

/** @var \App\Models\User $user */
$user->update([
    'password' => Hash::make($validated['new_password'])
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

    /**
 * Vérifier la disponibilité d'un livre via QR Code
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
        'message' => 'Proposition envoyée avec succès',
        'suggestion' => $suggestion,
    ]);
}

/**
 * Liste des propositions de l'étudiant
 */
public function apiMySuggestions(Request $request)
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
}