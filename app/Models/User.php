<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // ✅ ajouté

class User extends Authenticatable
{
    use HasApiTokens, Notifiable; // ✅ modifié

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'student_number',
        'program',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    // Relation : Un utilisateur (étudiant) peut avoir plusieurs emprunts
    public function userBorrows()
    {
        return $this->hasMany(Borrow::class, 'user_id');
    }

    // Relation : Un bibliothécaire peut traiter plusieurs emprunts (processedBorrows)
    public function processedBorrows()
    {
        return $this->hasMany(Borrow::class, 'librarian_id');
    }

    // Relation : Un utilisateur peut proposer plusieurs livres
    public function bookSuggestions()
    {
        return $this->hasMany(BookSuggestion::class);
    }

    // Relation : Un utilisateur peut avoir des livres en favoris
    public function favorites()
    {
        return $this->belongsToMany(Book::class, 'book_favorites')
                    ->withTimestamps();
    }

    public function borrowRequests()
    {
        return $this->hasMany(BorrowRequest::class);
    }
}
