<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\User;
use App\Models\BookSuggestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AdminController extends Controller
{
    // Dashboard principal
    public function dashboard()
    {
        $stats = [
            'total_books' => Book::count(),
            'total_students' => User::where('role', 'student')->count(),
            'total_librarians' => User::where('role', 'librarian')->count(),
            'active_borrows' => Borrow::where('status', 'active')->count(),
            'total_borrows' => Borrow::count(),
            'overdue_borrows' => Borrow::where('status', 'active')
                ->where('due_date', '<', Carbon::now())
                ->count(),
            'pending_suggestions' => BookSuggestion::where('status', 'pending')->count(),
        ];

        // Emprunts par mois (6 derniers mois)
        $monthlyBorrows = Borrow::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->where('created_at', '>=', Carbon::now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Catégories les plus empruntées
        $topCategories = Book::selectRaw('category, COUNT(borrows.id) as borrow_count')
            ->join('borrows', 'books.id', '=', 'borrows.book_id')
            ->groupBy('category')
            ->orderByDesc('borrow_count')
            ->limit(5)
            ->get();

        // Activités récentes
        $recentActivities = Borrow::with(['user', 'book'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'monthlyBorrows', 'topCategories', 'recentActivities'));
    }

    // === GESTION DES BIBLIOTHÉCAIRES ===

    public function librarians()
    {
        $librarians = User::where('role', 'librarian')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.librarians.index', compact('librarians'));
    }

    public function createLibrarian()
    {
        return view('admin.librarians.create');
    }

    public function storeLibrarian(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'librarian',
            'is_active' => true,
        ]);

        return redirect()->route('admin.librarians')->with('success', 'Bibliothécaire ajouté avec succès !');
    }

    public function editLibrarian(User $librarian)
    {
        return view('admin.librarians.edit', compact('librarian'));
    }

    public function updateLibrarian(Request $request, User $librarian)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $librarian->id,
            'password' => 'nullable|min:8|confirmed',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($validated['password']);
        }

        $librarian->update($data);

        return redirect()->route('admin.librarians')->with('success', 'Bibliothécaire modifié avec succès !');
    }

    public function deleteLibrarian(User $librarian)
    {
        $librarian->delete();
        return redirect()->route('admin.librarians')->with('success', 'Bibliothécaire supprimé avec succès !');
    }

    public function toggleLibrarianStatus(User $librarian)
    {
        $librarian->update(['is_active' => !$librarian->is_active]);
        return back()->with('success', 'Statut modifié avec succès !');
    }

    // === PARAMÈTRES SYSTÈME ===

    public function settings()
    {
        // Récupérer les paramètres depuis un fichier de config ou base de données
        $settings = [
            'borrow_duration' => config('library.borrow_duration', 14),
            'max_books_per_student' => config('library.max_books_per_student', 3),
            'library_email' => config('library.email', 'library@isimg.tn'),
        ];

        return view('admin.settings', compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'borrow_duration' => 'required|integer|min:1|max:90',
            'max_books_per_student' => 'required|integer|min:1|max:10',
            'library_email' => 'required|email',
        ]);

        // Sauvegarder dans un fichier .env ou base de données
        // Pour l'instant, on utilise la session
        session(['settings' => $validated]);

        return back()->with('success', 'Paramètres mis à jour avec succès !');
    }

    // === GESTION DES RETARDS ===

    public function retards()
    {
        $overdueBorrows = Borrow::with(['user', 'book'])
            ->where('status', 'active')
            ->where('due_date', '<', Carbon::now())
            ->orderBy('due_date', 'asc')
            ->paginate(20);

        return view('admin.retards.index', compact('overdueBorrows'));
    }
}