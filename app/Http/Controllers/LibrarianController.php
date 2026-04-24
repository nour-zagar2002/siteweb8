<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Carbon\Carbon;
use App\Models\BookSuggestion;
use Illuminate\Support\Facades\Auth;

class LibrarianController extends Controller
{
    // Dashboard principal
    public function dashboard()
    {
        $stats = [
            'total_books' => Book::count(),
            'available_books' => Book::where('available', '>', 0)->count(),
            'active_borrows' => Borrow::where('status', 'active')->count(),
            'overdue_borrows' => Borrow::where('status', 'active')
                ->where('due_date', '<', Carbon::now())
                ->count(),
            'total_students' => User::where('role', 'student')->count()
        ];

        $recent_borrows = Borrow::with(['user', 'book'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('librarian.dashboard', compact('stats', 'recent_borrows'));
    }

    // === GESTION DES LIVRES ===

public function books(Request $request)
    {
        $query = Book::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%")
                  ->orWhere('qr_code', 'like', "%{$search}%");  // ← AJOUT ICI
            });
        }

        $books = $query->orderBy('created_at', 'desc')->paginate(20);
        return view('librarian.books.index', compact('books'));
    }

    public function createBook()
    {
        return view('librarian.books.create');
    }

    public function storeBook(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books',
            'category' => 'required|string',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'publication_year' => 'nullable|integer',
            'publisher' => 'nullable|string',
            'image' => 'nullable|image|max:2048'
        ]);

        // Gérer l'upload de l'image
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images/books'), $imageName);
            $imagePath = 'images/books/' . $imageName;
        }

        // Générer QR Code unique
        $qr_code = 'BOOK-' . strtoupper(Str::random(10));

        $book = Book::create([
            'title' => $validated['title'],
            'author' => $validated['author'],
            'isbn' => $validated['isbn'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'quantity' => $validated['quantity'],
            'available' => $validated['quantity'],
            'qr_code' => $qr_code,
            'image' => $imagePath,
            'publication_year' => $validated['publication_year'] ?? null,
            'publisher' => $validated['publisher'] ?? null,
        ]);

        // Créer les dossiers s'ils n'existent pas
        if (!file_exists(public_path('qrcodes'))) {
            mkdir(public_path('qrcodes'), 0755, true);
        }
        if (!file_exists(public_path('images/books'))) {
            mkdir(public_path('images/books'), 0755, true);
        }

        // Générer l'image QR Code en SVG
        $qrCodePath = public_path('qrcodes/' . $qr_code . '.svg');
        file_put_contents($qrCodePath, QrCode::format('svg')->size(300)->generate($qr_code));

        return redirect()->route('librarian.books')->with('success', 'Livre ajouté avec succès !');
    }

    public function editBook(Book $book)
    {
        return view('librarian.books.edit', compact('book'));
    }

    public function updateBook(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books,isbn,' . $book->id,
            'category' => 'required|string',
            'description' => 'nullable|string',
            'quantity' => 'required|integer|min:1',
            'publication_year' => 'nullable|integer',
            'publisher' => 'nullable|string',
            'image' => 'nullable|image|max:2048'
        ]);

        // Gérer l'upload de la nouvelle image
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image
            if ($book->image && file_exists(public_path($book->image))) {
                unlink(public_path($book->image));
            }
            
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images/books'), $imageName);
            $validated['image'] = 'images/books/' . $imageName;
        }

        $book->update($validated);

        return redirect()->route('librarian.books')->with('success', 'Livre modifié avec succès !');
    }

    public function deleteBook(Book $book)
    {
        // Supprimer l'image si elle existe
        if ($book->image && file_exists(public_path($book->image))) {
            unlink(public_path($book->image));
        }
        
        // Supprimer le QR Code si il existe
        $qrPath = public_path('qrcodes/' . $book->qr_code . '.svg');
        if (file_exists($qrPath)) {
            unlink($qrPath);
        }
        
        $book->delete();
        return redirect()->route('librarian.books')->with('success', 'Livre supprimé avec succès !');
    }

    // === GESTION DES EMPRUNTS ===

    public function borrows()
    {
        $borrows = Borrow::with(['user', 'book'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('librarian.borrows.index', compact('borrows'));
    }

    public function scanQR()
    {
        return view('librarian.scan');
    }

    public function processQR(Request $request)
    {
        $qr_code = $request->input('qr_code');
        $book = Book::where('qr_code', $qr_code)->first();

        if (!$book) {
            return response()->json(['success' => false, 'message' => 'Livre introuvable']);
        }

        return response()->json([
            'success' => true,
            'book' => $book,
            'available' => $book->available > 0
        ]);
    }

   public function createBorrow(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'student_number' => 'required|string'
        ]);

        $student = User::where('student_number', $validated['student_number'])
                      ->where('role', 'student')
                      ->first();

        if (!$student) {
            return response()->json([
                'success' => false,
                'message' => 'Étudiant introuvable avec ce numéro.'
            ]);
        }

        if (!$student->is_active) {
            return response()->json([
                'success' => false,
                'message' => 'Compte étudiant désactivé.'
            ]);
        }

        $book = Book::find($validated['book_id']);

        if ($book->available <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Livre non disponible.'
            ]);
        }

        $activeLoans = Borrow::where('user_id', $student->id)
                            ->where('status', 'active')
                            ->count();

        if ($activeLoans >= 3) {
            return response()->json([
                'success' => false,
                'message' => 'Limite d\'emprunts atteinte (3 maximum).'
            ]);
        }

        $borrow = Borrow::create([
            'book_id' => $validated['book_id'],
            'user_id' => $student->id,
            'borrowed_at' => Carbon::now(),
            'due_date' => Carbon::now()->addDays(14),
            'status' => 'active'
        ]);

        $book->decrement('available');

        return response()->json([
            'success' => true,
            'message' => 'Emprunt enregistré avec succès !'
        ]);
    }

    public function returnBook(Borrow $borrow)
    {
        $borrow->update([
            'returned_at' => Carbon::now(),
            'status' => 'returned'
        ]);

        $borrow->book->increment('available');

        return back()->with('success', 'Livre retourné avec succès !');
    }

    // === GESTION DES ÉTUDIANTS ===

    public function students()
    {
        $students = User::where('role', 'student')
            ->withCount('userBorrows')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('librarian.students.index', compact('students'));
    }

    public function toggleStudentStatus(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', 'Statut modifié avec succès !');
    }
    // === GESTION DES PROPOSITIONS ===

    public function suggestions()
    {
        $suggestions = BookSuggestion::with('user')
            ->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected')")
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('librarian.suggestions.index', compact('suggestions'));
    }

    public function approveSuggestion(Request $request, BookSuggestion $suggestion)
    {
        $validated = $request->validate([
            'admin_note' => 'nullable|string'
        ]);

        $suggestion->update([
            'status' => 'approved',
            'admin_note' => $validated['admin_note'] ?? null,
            'processed_at' => Carbon::now()
        ]);

        // Automatically create a book from the suggestion
        if ($suggestion->isApproved()) {
            // Generate QR Code unique
            $qr_code = 'BOOK-' . strtoupper(Str::random(10));

            $book = Book::create([
                'title' => $suggestion->title,
                'author' => $suggestion->author,
                'isbn' => $suggestion->isbn,
                'category' => $suggestion->category,
                'description' => $suggestion->description,
                'quantity' => 1, // Default quantity
                'available' => 1, // Default availability
                'qr_code' => $qr_code,
            ]);

            // Create the qrcodes directory if it doesn't exist
            if (!file_exists(public_path('qrcodes'))) {
                mkdir(public_path('qrcodes'), 0755, true);
            }

            // Generate the QR Code SVG image
            $qrCodePath = public_path('qrcodes/' . $qr_code . '.svg');
            file_put_contents($qrCodePath, QrCode::format('svg')->size(300)->generate($qr_code));
        }

        return back()->with('success', 'Proposition approuvée avec succès !');
    }

    public function rejectSuggestion(Request $request, BookSuggestion $suggestion)
    {
        $validated = $request->validate([
            'admin_note' => 'required|string|max:500'
        ]);

        $suggestion->update([
            'status' => 'rejected',
            'admin_note' => $validated['admin_note'],
            'processed_at' => Carbon::now()
        ]);

        return back()->with('success', 'Proposition rejetée.');
    }

    public function showStudent(User $user)
    {
        $borrows = Borrow::where('user_id', $user->id)
            ->with('book')
            ->orderBy('created_at', 'desc')
            ->get();

        $activeBorrows = $borrows->where('status', 'active')->count();
        $returnedBorrows = $borrows->where('status', 'returned')->count();
        $overdueBorrows = $borrows->where('status', 'active')
            ->filter(function($borrow) {
                return now()->isAfter($borrow->due_date);
            })->count();

        return view('librarian.students.show', [
            'student' => $user,
            'borrows' => $borrows,
            'activeBorrows' => $activeBorrows,
            'returnedBorrows' => $returnedBorrows,
            'overdueBorrows' => $overdueBorrows
        ]);
    }
public function printQRCodes()
    {
        $books = Book::where('is_active', true)
            ->orderBy('title', 'asc')
            ->get();

        return view('librarian.qrcodes.print', compact('books'));
    }
    
}