<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\StudentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Routes publiques (sans authentification)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Routes protégées (nécessitent un token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    
    // Routes étudiant
    Route::get('/student/dashboard', [StudentController::class, 'dashboard']);
    Route::post('/student/check-book', [StudentController::class, 'checkBook']);
    Route::get('/student/catalog', [StudentController::class, 'catalog']);

    Route::post('/student/change-password', [StudentController::class, 'changePassword']);

    Route::post('/student/suggest-book', [StudentController::class, 'suggestBook']);
Route::get('/student/my-suggestions', [StudentController::class, 'mySuggestions']);
});