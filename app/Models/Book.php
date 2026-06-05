<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'isbn',
        'category',
        'description',
        'quantity',
        'available',
        'qr_code',
        'image',
        'publication_year',
        'publisher',
        'is_active'
    ];

    public function borrows()
    {
        return $this->hasMany(Borrow::class);
    }

    public function activeBorrows()
    {
        return $this->hasMany(Borrow::class)->where('status', 'active');
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'book_favorites')
                    ->withTimestamps();
    }

    public function borrowRequests()
    {
        return $this->hasMany(BorrowRequest::class);
    }

    public function isAvailable()
    {
        return $this->available > 0;
    }

    public function isFavoritedBy($userId)
    {
        return $this->favoritedBy()->where('user_id', $userId)->exists();
    }
}
