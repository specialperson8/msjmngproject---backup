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
    'user_id',
    'action',
    'isactive',
    'user_create',
    'user_update'
  ];

  protected $casts = [
    'created_at' => 'datetime',
    'updated_at' => 'datetime',
  ];

  /**
   * Get the card that owns the activity.
   */
  public function card(): BelongsTo
  {
    return $this->belongsTo(Card::class);
  }

  /**
   * Get the user that performed the activity.
   */
  public function user(): BelongsTo
  {
    return $this->belongsTo(User::class);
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
