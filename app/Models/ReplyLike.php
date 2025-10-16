<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReplyLike extends Model
{
    protected $fillable = ['user_id', 'comment_reply_id', 'is_like'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reply()
    {
        return $this->belongsTo(CommentReply::class, 'comment_reply_id');
    }
}
