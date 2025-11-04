<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Comment extends Model
{
  use HasFactory;

  protected $fillable = [
    'card_id',
    'user_id',
    'content',
    'original_message',
    'isactive',
    'user_create',
    'user_update'
  ];

  protected $casts = [
    'created_at' => 'datetime',
    'updated_at' => 'datetime',
    'original_message' => 'array'
  ];

  /**
   * Get the card that owns the comment.
   */
  public function card(): BelongsTo
  {
    return $this->belongsTo(Card::class);
  }

  /**
   * Get the user that created the comment.
   * Note: User model uses 'username' as primary key, but we need to join on 'id' column
   */
  public function user(): BelongsTo
  {
    return $this->belongsTo(User::class, 'user_id', 'id');
  }

  /**
   * Get the replies for this comment.
   */
  public function replies()
  {
    return $this->hasMany(CommentReply::class, 'parent_comment_id')
                ->where('isactive', '1')
                ->whereNull('reply_to_reply_id') // Only get top-level replies
                ->with(['user', 'childReplies' => function($query) {
                    $query->where('isactive', '1')
                          ->with(['user', 'childReplies' => function($subQuery) {
                              $subQuery->where('isactive', '1')->with('user');
                          }]);
                }]);
  }

  /**
   * Get the reactions for this comment.
   */
  public function reactions()
  {
    return $this->hasMany(CommentReaction::class);
  }

  /**
   * Scope active comments.
   */
  public function scopeActive($query)
  {
    return $query->where('isactive', '1');
  }
}
