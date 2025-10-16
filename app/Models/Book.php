<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'author',
        'publisher',
        'isbn',
        'description',
        'stock',
        'cover_image',
        'year_published',
        'category_id'
    ];

    /**
     * Relationship: satu buku bisa punya banyak peminjaman
     */
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    /**
     * Get the category that owns the book.
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the ratings for the book.
     */
    public function ratings()
    {
        return $this->hasMany(BookRating::class);
    }

    /**
     * Get the comments for the book.
     */
    public function comments()
    {
        return $this->hasMany(BookComment::class);
    }

    /**
     * Get the average rating for the book.
     */
    public function getAverageRatingAttribute()
    {
        return $this->ratings()->avg('rating') ?? 0;
    }
}
