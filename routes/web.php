<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LibrarianController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PagesController;
use App\Http\Controllers\ChatbotController;
// Page d'accueil
Route::get('/', [AuthController::class, 'home'])->name('home');

// Routes d'authentification (accessibles aux invités uniquement)
Route::middleware('guest')->group(function () {
    // Inscription
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
    
    // Vérification email
    Route::get('/verification', [AuthController::class, 'showVerification'])->name('verification.show');
    Route::post('/verification', [AuthController::class, 'verifyCode'])->name('verification.verify');
    Route::post('/verification/resend', [AuthController::class, 'resendCode'])->name('verification.resend');
    
    // Connexion
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

});

// Déconnexion
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Routes protégées par authentification
Route::middleware(['auth'])->group(function () {
    
    // Dashboard Admin
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');
    });
    
    // Dashboard Bibliothécaire
    Route::middleware(['role:librarian'])->prefix('librarian')->name('librarian.')->group(function () {
        Route::get('/dashboard', [LibrarianController::class, 'dashboard'])->name('dashboard');
        
        // Gestion des livres
        Route::get('/books', [LibrarianController::class, 'books'])->name('books');
        Route::get('/books/create', [LibrarianController::class, 'createBook'])->name('books.create');
        Route::post('/books', [LibrarianController::class, 'storeBook'])->name('books.store');
        Route::get('/books/{book}/edit', [LibrarianController::class, 'editBook'])->name('books.edit');
        Route::put('/books/{book}', [LibrarianController::class, 'updateBook'])->name('books.update');
        Route::delete('/books/{book}', [LibrarianController::class, 'deleteBook'])->name('books.delete');
        
        // Gestion des emprunts
        Route::get('/borrows', [LibrarianController::class, 'borrows'])->name('borrows');
        Route::get('/borrow-requests', [LibrarianController::class, 'borrowRequests'])->name('borrow-requests');
        Route::post('/borrow-requests/{borrowRequest}/approve', [LibrarianController::class, 'approveBorrowRequest'])->name('borrow-requests.approve');
        Route::get('/scan', [LibrarianController::class, 'scanQR'])->name('scan');
        Route::post('/scan/process', [LibrarianController::class, 'processQR'])->name('scan.process');
        Route::post('/borrows/create', [LibrarianController::class, 'createBorrow'])->name('borrows.create');
        Route::put('/borrows/{borrow}/return', [LibrarianController::class, 'returnBook'])->name('borrows.return');
        
        // Gestion des étudiants
        Route::get('/students', [LibrarianController::class, 'students'])->name('students');
        Route::get('/students/{user}', [LibrarianController::class, 'showStudent'])->name('students.show');
        Route::put('/students/{user}/toggle', [LibrarianController::class, 'toggleStudentStatus'])->name('students.toggle');
        
        // Gestion des propositions de livres
        Route::get('/suggestions', [LibrarianController::class, 'suggestions'])->name('suggestions');
        Route::put('/suggestions/{suggestion}/approve', [LibrarianController::class, 'approveSuggestion'])->name('suggestions.approve');
        Route::put('/suggestions/{suggestion}/reject', [LibrarianController::class, 'rejectSuggestion'])->name('suggestions.reject');
        
        // Impression QR Codes
        Route::get('/qrcodes/print', [LibrarianController::class, 'printQRCodes'])->name('qrcodes.print');
    });
    
// Routes Étudiant
Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/scan', [StudentController::class, 'scanQR'])->name('scan');
    Route::post('/scan/process', [StudentController::class, 'processQR'])->name('scan.process');
    Route::get('/suggest-book', [StudentController::class, 'suggestBookForm'])->name('suggest-book');
    Route::post('/suggest-book', [StudentController::class, 'storeSuggestion'])->name('suggest-book.store');
    Route::get('/my-suggestions', [StudentController::class, 'mySuggestions'])->name('my-suggestions');
    Route::get('/catalog', [StudentController::class, 'catalog'])->name('catalog');
    Route::get('/history', [StudentController::class, 'history'])->name('history');
    Route::get('/overdue', [StudentController::class, 'overdue'])->name('overdue'); // ← NOUVELLE ROUTE
    Route::get('/settings', [StudentController::class, 'settings'])->name('settings');
    Route::post('/settings/password', [StudentController::class, 'updatePassword'])->name('settings.password');
    Route::post('/mark-suggestions-read', [StudentController::class, 'markSuggestionsAsRead'])->name('mark-suggestions-read');
    Route::post('/favorites/{book}', [StudentController::class, 'toggleFavorite'])->name('favorites.toggle');
    Route::post('/borrow-requests/{book}', [StudentController::class, 'requestBorrow'])->name('borrow-requests.store');
});

    // Routes Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Gestion des bibliothécaires
    Route::get('/librarians', [AdminController::class, 'librarians'])->name('librarians');
    Route::get('/librarians/create', [AdminController::class, 'createLibrarian'])->name('librarians.create');
    Route::post('/librarians', [AdminController::class, 'storeLibrarian'])->name('librarians.store');
    Route::get('/librarians/{librarian}/edit', [AdminController::class, 'editLibrarian'])->name('librarians.edit');
    Route::put('/librarians/{librarian}', [AdminController::class, 'updateLibrarian'])->name('librarians.update');
    Route::delete('/librarians/{librarian}', [AdminController::class, 'deleteLibrarian'])->name('librarians.delete');
    Route::put('/librarians/{librarian}/toggle', [AdminController::class, 'toggleLibrarianStatus'])->name('librarians.toggle');
    
    // Paramètres
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::put('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');

    // Gestion des retards
    Route::get('/retards', [AdminController::class, 'retards'])->name('retards');
});

});

// Pages publiques (accessibles à tous)
Route::get('/about', [PagesController::class, 'about'])->name('about');
Route::get('/contact', [PagesController::class, 'contact'])->name('contact');
Route::post('/contact', [PagesController::class, 'sendContactMessage'])->name('contact.send');
Route::get('/help', [PagesController::class, 'help'])->name('help');
Route::get('/privacy', [PagesController::class, 'privacy'])->name('privacy');

// Chatbot
Route::post('/chatbot/chat', [ChatbotController::class, 'chat'])->middleware('auth')->name('chatbot.chat');
