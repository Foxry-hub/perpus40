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
        'synopsis',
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
}
