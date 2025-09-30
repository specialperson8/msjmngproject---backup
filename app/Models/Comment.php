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
    'isactive',
    'user_create',
    'user_update'
  ];

  protected $casts = [
    'created_at' => 'datetime',
    'updated_at' => 'datetime',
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
   */
  public function user(): BelongsTo
  {
    return $this->belongsTo(User::class, 'user_id', 'id');
  }

  /**
   * Scope active comments.
   */
  public function scopeActive($query)
  {
    return $query->where('isactive', '1');
  }
}
