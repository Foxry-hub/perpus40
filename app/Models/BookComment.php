<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BookComment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'book_id',
        'user_id',
        'comment'
    ];

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function likes()
    {
        return $this->hasMany(CommentLike::class, 'book_comment_id');
    }

    public function replies()
    {
        return $this->hasMany(CommentReply::class, 'book_comment_id');
    }

    public function likesCount()
    {
        return $this->likes()->where('is_like', true)->count();
    }

    public function dislikesCount()
    {
        return $this->likes()->where('is_like', false)->count();
    }

    public function userLikeStatus($userId)
    {
        $like = $this->likes()->where('user_id', $userId)->first();
        if (!$like) return null;
        return $like->is_like ? 'like' : 'dislike';
    }
}