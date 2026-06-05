<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\BorrowRequest;
use App\Models\User;
use App\Models\BookSuggestion;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LibrarianController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_books' => Book::count(),
            'available_books' => Book::where('available', '>', 0)->count(),
            'active_borrows' => Borrow::where('status', 'active')->count(),
            'overdue_borrows' => Borrow::where('status', 'active')->where('due_date', '<', Carbon::now())->count(),
            'total_students' => User::where('role', 'student')->count(),
            'pending_borrow_requests' => BorrowRequest::where('status', 'pending')->count(),
        ];

        $recent_borrows = Borrow::with(['user', 'book'])->orderBy('created_at', 'desc')->take(5)->get();

        return view('librarian.dashboard', compact('stats', 'recent_borrows'));
    }

    public function books(Request $request)
    {
        $search = $request->input('search', '');
        $category = $request->input('category', '');
        $availableOnly = $request->boolean('available');

        $categories = Book::select('category')
            ->distinct()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->orderBy('category', 'asc')
            ->pluck('category');

        $query = Book::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('isbn', 'like', "%{$search}%")
                    ->orWhere('qr_code', 'like', "%{$search}%");
            });
        }

        if ($category !== '') {
            $query->where('category', 'like', "%{$category}%");
        }

        if ($availableOnly) {
            $query->where('available', '>', 0);
        }

        $books = $query->orderBy('created_at', 'desc')->paginate(20)->appends($request->query());

        return view('librarian.books.index', compact('books', 'search', 'categories', 'category', 'availableOnly'));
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
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images/books'), $imageName);
            $imagePath = 'images/books/' . $imageName;
        }

        $qr_code = 'BOOK-' . strtoupper(Str::random(10));

        Book::create([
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

        $this->ensureQrCode($qr_code);

        return redirect()->route('librarian.books')->with('success', 'Livre ajoute avec succes !');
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
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($book->image && file_exists(public_path($book->image))) {
                unlink(public_path($book->image));
            }

            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images/books'), $imageName);
            $validated['image'] = 'images/books/' . $imageName;
        }

        $book->update($validated);

        return redirect()->route('librarian.books')->with('success', 'Livre modifie avec succes !');
    }

    public function deleteBook(Book $book)
    {
        if ($book->image && file_exists(public_path($book->image))) {
            unlink(public_path($book->image));
        }

        $qrPath = public_path('qrcodes/' . $book->qr_code . '.svg');
        if (file_exists($qrPath)) {
            unlink($qrPath);
        }

        $book->delete();

        return redirect()->route('librarian.books')->with('success', 'Livre supprime avec succes !');
    }

    public function borrows()
    {
        $borrows = Borrow::with(['user', 'book'])->orderBy('created_at', 'desc')->paginate(20);

        return view('librarian.borrows.index', compact('borrows'));
    }

    public function borrowRequests()
    {
        $requests = BorrowRequest::with(['user', 'book'])
            ->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected')")
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('librarian.borrow-requests.index', compact('requests'));
    }

    public function approveBorrowRequest(BorrowRequest $borrowRequest)
    {
        if ($borrowRequest->status !== 'pending') {
            return back()->with('error', 'Cette demande a deja ete traitee.');
        }

        $borrow = null;

        try {
            DB::transaction(function () use ($borrowRequest, &$borrow) {
                $borrowRequest->load(['user', 'book']);
                $student = $borrowRequest->user;
                $book = Book::where('id', $borrowRequest->book_id)->lockForUpdate()->firstOrFail();

                if (!$student->is_active) {
                    throw new \RuntimeException('Compte etudiant desactive.');
                }

                if ($book->available <= 0) {
                    throw new \RuntimeException('Livre non disponible.');
                }

                $activeLoans = Borrow::where('user_id', $student->id)->where('status', 'active')->count();
                if ($activeLoans >= 3) {
                    throw new \RuntimeException('Limite d\'emprunts atteinte (3 maximum).');
                }

                $alreadyBorrowed = Borrow::where('user_id', $student->id)
                    ->where('book_id', $book->id)
                    ->where('status', 'active')
                    ->exists();

                if ($alreadyBorrowed) {
                    throw new \RuntimeException('Cet etudiant a deja un emprunt actif pour ce livre.');
                }

                $borrow = Borrow::create([
                    'book_id' => $book->id,
                    'user_id' => $student->id,
                    'borrowed_at' => Carbon::now(),
                    'due_date' => Carbon::now()->addDays(14),
                    'status' => 'active',
                    'notes' => 'Cree depuis une demande d\'emprunt etudiant.',
                ]);

                $book->decrement('available');

                $borrowRequest->update([
                    'status' => 'approved',
                    'processed_by' => Auth::id(),
                    'processed_at' => Carbon::now(),
                    'borrow_id' => $borrow->id,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Emprunt enregistre avec succes depuis la demande.');
    }

    public function scanQR()
    {
        return view('librarian.scan');
    }

    public function processQR(Request $request)
    {
        $book = Book::where('qr_code', $request->input('qr_code'))->first();

        if (!$book) {
            return response()->json(['success' => false, 'message' => 'Livre introuvable']);
        }

        return response()->json(['success' => true, 'book' => $book, 'available' => $book->available > 0]);
    }

    public function createBorrow(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'student_number' => 'required|string',
        ]);

        $student = User::where('student_number', $validated['student_number'])->where('role', 'student')->first();

        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Etudiant introuvable avec ce numero.']);
        }

        if (!$student->is_active) {
            return response()->json(['success' => false, 'message' => 'Compte etudiant desactive.']);
        }

        $book = Book::find($validated['book_id']);

        if ($book->available <= 0) {
            return response()->json(['success' => false, 'message' => 'Livre non disponible.']);
        }

        $activeLoans = Borrow::where('user_id', $student->id)->where('status', 'active')->count();
        if ($activeLoans >= 3) {
            return response()->json(['success' => false, 'message' => 'Limite d\'emprunts atteinte (3 maximum).']);
        }

        Borrow::create([
            'book_id' => $validated['book_id'],
            'user_id' => $student->id,
            'borrowed_at' => Carbon::now(),
            'due_date' => Carbon::now()->addDays(14),
            'status' => 'active',
        ]);

        $book->decrement('available');

        return response()->json(['success' => true, 'message' => 'Emprunt enregistre avec succes !']);
    }

    public function returnBook(Borrow $borrow)
    {
        $borrow->update([
            'returned_at' => Carbon::now(),
            'status' => 'returned',
        ]);

        $borrow->book->increment('available');

        return back()->with('success', 'Livre retourne avec succes !');
    }

    public function students()
    {
        $students = User::where('role', 'student')->withCount('userBorrows')->orderBy('created_at', 'desc')->paginate(20);

        return view('librarian.students.index', compact('students'));
    }

    public function toggleStudentStatus(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);

        return back()->with('success', 'Statut modifie avec succes !');
    }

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
            'admin_note' => 'nullable|string|max:500',
        ]);

        $response = $validated['admin_note'] ?? null;

        $suggestion->update([
            'status' => 'approved',
            'admin_note' => $response,
            'librarian_response' => $response,
            'processed_at' => Carbon::now(),
        ]);

        Notification::create([
            'user_id' => $suggestion->user_id,
            'type' => 'suggestion_approved',
            'title' => 'Proposition acceptee',
            'message' => 'Votre proposition "' . $suggestion->title . '" a ete acceptee.',
            'is_read' => false,
        ]);

        $canAutoCreate = $suggestion->isbn && !Book::where('isbn', $suggestion->isbn)->exists();

        if ($canAutoCreate) {
            $qr_code = 'BOOK-' . strtoupper(Str::random(10));

            Book::create([
                'title' => $suggestion->title,
                'author' => $suggestion->author,
                'isbn' => $suggestion->isbn,
                'category' => $suggestion->category,
                'description' => $suggestion->description,
                'quantity' => 1,
                'available' => 1,
                'qr_code' => $qr_code,
            ]);

            $this->ensureQrCode($qr_code);

            return back()->with('success', 'Proposition approuvee et livre cree automatiquement !');
        }

        return redirect()->route('librarian.books.create')
            ->with('info', 'Proposition approuvee. Veuillez completer les informations pour creer le livre.');
    }

    public function rejectSuggestion(Request $request, BookSuggestion $suggestion)
    {
        $validated = $request->validate([
            'admin_note' => 'required|string|max:500',
        ]);

        $suggestion->update([
            'status' => 'rejected',
            'admin_note' => $validated['admin_note'],
            'librarian_response' => $validated['admin_note'],
            'processed_at' => Carbon::now(),
        ]);

        Notification::create([
            'user_id' => $suggestion->user_id,
            'type' => 'suggestion_rejected',
            'title' => 'Proposition refusee',
            'message' => 'Votre proposition "' . $suggestion->title . '" a ete refusee.',
            'is_read' => false,
        ]);

        return back()->with('success', 'Proposition rejetee.');
    }

    public function showStudent(User $user)
    {
        $borrows = Borrow::where('user_id', $user->id)->with('book')->orderBy('created_at', 'desc')->get();
        $activeBorrows = $borrows->where('status', 'active')->count();
        $returnedBorrows = $borrows->where('status', 'returned')->count();
        $overdueBorrows = $borrows->where('status', 'active')->filter(function ($borrow) {
            return now()->isAfter($borrow->due_date);
        })->count();

        return view('librarian.students.show', [
            'student' => $user,
            'borrows' => $borrows,
            'activeBorrows' => $activeBorrows,
            'returnedBorrows' => $returnedBorrows,
            'overdueBorrows' => $overdueBorrows,
        ]);
    }

    public function printQRCodes()
    {
        $books = Book::query()->when(schemaHasColumn('books', 'is_active'), function ($query) {
            $query->where('is_active', true);
        })->orderBy('title', 'asc')->get();

        return view('librarian.qrcodes.print', compact('books'));
    }

    private function ensureQrCode(string $qrCode): void
    {
        if (!file_exists(public_path('qrcodes'))) {
            mkdir(public_path('qrcodes'), 0755, true);
        }

        $qrCodePath = public_path('qrcodes/' . $qrCode . '.svg');
        file_put_contents($qrCodePath, QrCode::format('svg')->size(300)->generate($qrCode));
    }
}

if (!function_exists('schemaHasColumn')) {
    function schemaHasColumn(string $table, string $column): bool
    {
        return \Illuminate\Support\Facades\Schema::hasColumn($table, $column);
    }
}