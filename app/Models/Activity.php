<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Activity extends Model
{
  use HasFactory;

  protected $fillable = [
    'card_id',
    'board_id',
    'user_id',
    'action',
    'description',
    'data',
    'is_read',
    'read_at',
    'isactive',
    'user_create',
    'user_update'
  ];

  protected $casts = [
    'created_at' => 'datetime',
    'updated_at' => 'datetime',
    'read_at' => 'datetime',
    'data' => 'array',
    'is_read' => 'boolean'
  ];

  /**
   * Get the card that owns the activity.
   */
  public function card(): BelongsTo
  {
    return $this->belongsTo(Card::class);
  }

  /**
   * Get the user who receives this notification.
   */
  public function user(): BelongsTo
  {
    return $this->belongsTo(User::class, 'user_id', 'id');
  }

  /**
   * Get the user who performed the action (actor).
   * Uses user_create field which stores the username.
   */
  public function actor(): BelongsTo
  {
    return $this->belongsTo(User::class, 'user_create', 'username');
  }

  /**
   * Get the board related to the activity.
   */
  public function board(): BelongsTo
  {
    return $this->belongsTo(Board::class);
  }

  /**
   * Scope active activities.
   */
  public function scopeActive($query)
  {
    return $query->where('isactive', '1');
  }

  /**
   * Scope recent activities.
   */
  public function scopeRecent($query, $limit = 10)
  {
    return $query->orderBy('created_at', 'desc')->limit($limit);
  }
}
