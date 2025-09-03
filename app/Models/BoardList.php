<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BoardList extends Model
{
  use HasFactory;

  protected $table = 'lists';

  protected $fillable = [
    'board_id',
    'title',
    'position',
    'isactive',
    'user_create',
    'user_update'
  ];

  protected $casts = [
    'position' => 'integer',
    'created_at' => 'datetime',
    'updated_at' => 'datetime',
  ];

  /**
   * Get the board that owns the list.
   */
  public function board(): BelongsTo
  {
    return $this->belongsTo(Board::class);
  }

  /**
   * Get the cards for the list.
   */
  public function cards(): HasMany
  {
    return $this->hasMany(Card::class, 'list_id');
  }

  /**
   * Get active cards for the list.
   */
  public function activeCards(): HasMany
  {
    return $this->cards()->where('isactive', '1');
  }

  /**
   * Scope active lists.
   */
  public function scopeActive($query)
  {
    return $query->where('isactive', '1');
  }

  /**
   * Scope lists ordered by position.
   */
  public function scopeOrdered($query)
  {
    return $query->orderBy('position', 'asc');
  }
}
