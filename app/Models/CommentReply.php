<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CommentReply extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['book_comment_id', 'user_id', 'reply', 'parent_user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function comment()
    {
        return $this->belongsTo(BookComment::class, 'book_comment_id');
    }

    public function parentUser()
    {
        return $this->belongsTo(User::class, 'parent_user_id');
    }

    public function likes()
    {
        return $this->hasMany(ReplyLike::class, 'comment_reply_id');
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
