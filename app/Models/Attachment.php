<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attachment extends Model
{
  use HasFactory;

  protected $fillable = [
    'card_id',
    'filename',
    'file_path',
    'type',
    'isactive',
    'user_create',
    'user_update'
  ];

  protected $casts = [
    'created_at' => 'datetime',
    'updated_at' => 'datetime',
  ];

  /**
   * Get the card that owns the attachment.
   */
  public function card(): BelongsTo
  {
    return $this->belongsTo(Card::class);
  }

  /**
   * Scope active attachments.
   */
  public function scopeActive($query)
  {
    return $query->where('isactive', '1');
  }

  /**
   * Get file size in human readable format.
   */
  public function getFileSizeAttribute(): ?string
  {
    if (file_exists(storage_path('app/' . $this->file_path))) {
      $size = filesize(storage_path('app/' . $this->file_path));
      return $this->formatBytes($size);
    }
    return null;
  }

  /**
   * Format bytes to human readable format.
   */
  private function formatBytes($bytes, $precision = 2): string
  {
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    for ($i = 0; $bytes > 1024; $i++) {
      $bytes /= 1024;
    }
    return round($bytes, $precision) . ' ' . $units[$i];
  }

  /**
   * Check if attachment is an image.
   */
  public function isImage(): bool
  {
    return str_starts_with($this->type, 'image/');
  }

  /**
   * Get full file URL.
   */
  public function getFileUrlAttribute(): string
  {
    return asset('storage/' . $this->file_path);
  }
}
