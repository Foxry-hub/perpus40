<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserProfile extends Model
{
    use HasFactory;

    // Izinkan kolom ini untuk mass assignment
    protected $fillable = [
        'user_id',
        'full_name',
        'nisn',
        'address',
        'phone',
        'birth_date',
        'bio',
        'avatar',
        'is_complete',
    ];

    // Cast kolom ke tipe data yang sesuai
    protected $casts = [
        'birth_date' => 'date',
        'is_complete' => 'boolean',
    ];

    // Relasi balik ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
