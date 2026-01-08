<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
  use HasApiTokens, HasFactory, Notifiable;

  /**
   * The attributes that are mass assignable.
   *
   * @var array<int, string>
   */

  protected $table = 'users';
  protected $primaryKey = 'username';
  public $incrementing = false;
  protected $keyType = 'string';
  protected $fillable = [
    'username',
    'firstname',
    'lastname',
    'email',
    'password',
    'address',
    'city',
    'country',
    'postal',
    'about',
    'idroles',
    'image',
    'notification_preferences'
  ];

  /**
   * The attributes that should be hidden for serialization.
   *
   * @var array<int, string>
   */
  protected $hidden = [
    'password',
    'remember_token',
  ];

  /**
   * The attributes that should be cast.
   *
   * @var array<string, string>
   */
  protected $casts = [
    'email_verified_at' => 'datetime',
    'notification_preferences' => 'array',
  ];

  /**
   * Always encrypt the password when it is updated.
   *
   * @param $value
   * @return string
   */
  public function setPasswordAttribute($value)
  {
    $this->attributes['password'] = bcrypt($value);
  }

  /**
   * Get the boards that the user is a member of.
   */
  public function boards()
  {
    return $this->belongsToMany(Board::class, 'board_user', 'user_id', 'board_id', 'id', 'id')
      ->withPivot('role_in_board', 'isactive', 'user_create', 'user_update')
      ->withTimestamps();
  }

  /**
   * Get active boards for the user.
   */
  public function activeBoards()
  {
    return $this->boards()->wherePivot('isactive', '1');
  }

  /**
   * Get the cards assigned to this user.
   */
  public function cards()
  {
    return $this->belongsToMany(Card::class, 'card_user', 'user_id', 'card_id', 'id', 'id')
      ->withPivot('isactive', 'user_create', 'user_update')
      ->withTimestamps();
  }

  /**
   * Get active cards assigned to the user.
   */
  public function activeCards()
  {
    return $this->cards()->wherePivot('isactive', '1');
  }

  /**
   * Get notification preferences with defaults.
   */
  public function getNotificationPreferences()
  {
    $defaults = [
      'card_created' => false,
      'card_updated' => false,
      'card_moved' => false,
      'card_deleted' => false,
      'comment_added' => false,
      'card_assigned' => false,
      'due_date' => false,
    ];

    return array_merge($defaults, $this->notification_preferences ?? []);
  }

  /**
   * Check if user wants email notification for a specific action.
   */
  public function wantsNotificationFor($action)
  {
    $preferences = $this->getNotificationPreferences();
    return isset($preferences[$action]) ? (bool) $preferences[$action] : false;
  }
}
