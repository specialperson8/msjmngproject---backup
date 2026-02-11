<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Board extends Model
{
  use HasFactory;

  protected $fillable = [
    'title',
    'image_path',
    'enable_mis',
    'isactive',
    'user_create',
    'user_update'
  ];

  protected $casts = [
    'enable_mis' => 'boolean',
    'created_at' => 'datetime',
    'updated_at' => 'datetime',
  ];

  /**
   * Get the users that belong to the board.
   */
  public function users(): BelongsToMany
  {
    return $this->belongsToMany(User::class, 'board_user', 'board_id', 'user_id', 'id', 'id')
      ->withPivot('role_in_board', 'isactive', 'user_create', 'user_update')
      ->withTimestamps();
  }

  /**
   * Get the lists for the board.
   */
  public function lists(): HasMany
  {
    return $this->hasMany(BoardList::class);
  }

  /**
   * Get active users of the board.
   */
  public function activeUsers(): BelongsToMany
  {
    return $this->users()->wherePivot('isactive', '1');
  }

  /**
   * Get board admins.
   */
  public function admins(): BelongsToMany
  {
    return $this->users()->wherePivot('role_in_board', 'admin')->wherePivot('isactive', '1');
  }

  /**
   * Get board members.
   */
  public function members(): BelongsToMany
  {
    return $this->users()->wherePivot('role_in_board', 'member')->wherePivot('isactive', '1');
  }

  /**
   * Get board viewers.
   */
  public function viewers(): BelongsToMany
  {
    return $this->users()->wherePivot('role_in_board', 'viewer')->wherePivot('isactive', '1');
  }

  /**
   * Check if user is admin of the board.
   */
  public function isAdmin($userId): bool
  {
    return $this->users()
      ->wherePivot('user_id', $userId)
      ->wherePivot('role_in_board', 'admin')
      ->wherePivot('isactive', '1')
      ->exists();
  }

  /**
   * Check if user has access to the board.
   */
  public function hasAccess($userId): bool
  {
    return $this->users()
      ->wherePivot('user_id', $userId)
      ->wherePivot('isactive', '1')
      ->exists();
  }

  /**
   * Scope active boards.
   */
  public function scopeActive($query)
  {
    return $query->where('isactive', '1');
  }

  /**
   * Scope boards for specific user.
   */
  public function scopeForUser($query, $userId)
  {
    return $query->whereHas('users', function ($q) use ($userId) {
      $q->where('user_id', $userId)->where('board_user.isactive', '1');
    });
  }

  /**
   * Get recently viewed boards (ordered by updated_at).
   */
  public function scopeRecentlyViewed($query, $userId, $limit = 5)
  {
    return $query->forUser($userId)
      ->active()
      ->orderBy('updated_at', 'desc')
      ->limit($limit);
  }

  /**
   * Get all cards through lists.
   */
  public function cards()
  {
    return $this->hasManyThrough(Card::class, BoardList::class, 'board_id', 'list_id');
  }

  /**
   * Get active cards through lists.
   */
  public function activeCards()
  {
    return $this->cards()->where('cards.isactive', '1');
  }

  /**
   * Get active lists.
   */
  public function activeLists(): HasMany
  {
    return $this->lists()->where('isactive', '1')->orderBy('position');
  }
}
