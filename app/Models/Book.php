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

    public function isAvailable()
    {
        return $this->available > 0;
    }
}