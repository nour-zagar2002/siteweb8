<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\StudentController;
use App\Http\Controllers\ChatbotController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Routes publiques
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Routes protégées
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Routes étudiant
    Route::get('/student/dashboard', [StudentController::class, 'dashboard']);
    Route::post('/student/check-book', [StudentController::class, 'checkBook']);
    Route::get('/student/catalog', [StudentController::class, 'catalog']);
    Route::post('/student/change-password', [StudentController::class, 'changePassword']);

    // Demande d'emprunt
    Route::post('/student/books/{book}/borrow', [StudentController::class, 'requestBorrow']);

    // Suggestions
    Route::post('/student/suggest-book', [StudentController::class, 'suggestBook']);
    Route::get('/student/my-suggestions', [StudentController::class, 'mySuggestions']);

    // Notifications
    Route::get('/student/notifications', [StudentController::class, 'getNotifications']);
    Route::post('/student/notifications/{id}/mark-read', [StudentController::class, 'markAsRead']);
    Route::post('/student/notifications/mark-all-read', [StudentController::class, 'markAllAsRead']);

    // Chatbot
    Route::post('/chatbot/chat', [ChatbotController::class, 'chat']);
});