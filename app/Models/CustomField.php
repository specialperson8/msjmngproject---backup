<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomField extends Model
{
  protected $fillable = [
    'card_id',
    'name',
    'type',
    'value',
    'isactive',
    'user_create',
    'user_update',
  ];

  public function card()
  {
    return $this->belongsTo(Card::class);
  }
}
