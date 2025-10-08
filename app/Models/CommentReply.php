<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CommentReply extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_comment_id',
        'reply_to_reply_id',
        'card_id',
        'user_id',
        'content',
        'original_message',
        'isactive',
        'user_create',
        'user_update'
    ];

    protected $casts = [
        'original_message' => 'array'
    ];

    public function parentComment()
    {
        return $this->belongsTo(Comment::class, 'parent_comment_id');
    }

    public function replyToReply()
    {
        return $this->belongsTo(CommentReply::class, 'reply_to_reply_id');
    }

    public function childReplies()
    {
        return $this->hasMany(CommentReply::class, 'reply_to_reply_id')
                    ->where('isactive', '1')
                    ->with(['user', 'childReplies']);
    }

    public function card()
    {
        return $this->belongsTo(Card::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
