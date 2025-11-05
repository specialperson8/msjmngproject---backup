<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\CustomField;

class Card extends Model
{
  use HasFactory;

  protected $fillable = [
    'list_id',
    'title',
    'description',
    'due_date',
    'reminder',
    'reminder_sent',
    'position',
    'user_id',
    'isactive',
    'user_create',
    'user_update'
  ];

  protected $casts = [
    'due_date' => 'datetime',
    'created_at' => 'datetime',
    'updated_at' => 'datetime',
  ];

  /**
   * Get the list that owns the card.
   */
  public function list(): BelongsTo
  {
    return $this->belongsTo(BoardList::class, 'list_id');
  }

  /**
   * Get the user who created this card.
   */
  public function creator(): BelongsTo
  {
    return $this->belongsTo(User::class, 'user_id');
  }

  /**
   * Alias for creator relationship (for backward compatibility).
   */
  public function user(): BelongsTo
  {
    return $this->creator();
  }

  /**
   * Get the user who last updated this card (e.g., set reminder).
   */
  public function updater(): BelongsTo
  {
    return $this->belongsTo(User::class, 'user_update', 'id');
  }

  /**
   * Get the board through the list.
   */
  public function board()
  {
    return $this->hasOneThrough(Board::class, BoardList::class, 'id', 'id', 'list_id', 'board_id');
  }

  /**
   * Get the users assigned to this card.
   */
  public function users(): BelongsToMany
  {
    return $this->belongsToMany(User::class, 'card_user', 'card_id', 'user_id', 'id', 'id')
      ->withPivot('isactive', 'user_create', 'user_update')
      ->withTimestamps();
  }

  /**
   * Get active users assigned to this card.
   */
  public function activeUsers(): BelongsToMany
  {
    return $this->users()->wherePivot('isactive', '1');
  }

  /**
   * Get the comments for this card.
   */
  public function comments(): HasMany
  {
    return $this->hasMany(Comment::class);
  }

  /**
   * Get the attachments for this card.
   */
  public function attachments(): HasMany
  {
    return $this->hasMany(Attachment::class);
  }

  /**
   * Get the activities for this card.
   */
  public function activities(): HasMany
  {
    return $this->hasMany(Activity::class);
  }

  /**
   * Scope active cards.
   */
  public function scopeActive($query)
  {
    return $query->where('isactive', '1');
  }

  /**
   * Scope cards with due date.
   */
  public function scopeWithDueDate($query)
  {
    return $query->whereNotNull('due_date');
  }

  /**
   * Scope overdue cards.
   */
  public function scopeOverdue($query)
  {
    return $query->whereNotNull('due_date')
      ->where('due_date', '<', now()->toDateString());
  }

  /**
   * Scope cards due today.
   */
  public function scopeDueToday($query)
  {
    return $query->whereNotNull('due_date')
      ->where('due_date', now()->toDateString());
  }

  /**
   * Check if card is overdue.
   */
  public function isOverdue(): bool
  {
    return $this->due_date && $this->due_date->lt(now());
  }

  /**
   * Check if card is due today.
   */
  public function isDueToday(): bool
  {
    return $this->due_date && $this->due_date->isToday();
  }

  /**
   * Get formatted due date.
   */
  public function getFormattedDueDateAttribute(): ?string
  {
    return $this->due_date ? $this->due_date->format('M d, Y') : null;
  }

  public function customFields()
  {
    return $this->hasMany(CustomField::class);
  }
}
