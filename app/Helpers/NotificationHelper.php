<?php

namespace App\Helpers;

class NotificationHelper
{
  /**
   * Get avatar color based on action
   */
  public static function getAvatarColor($action)
  {
    $colors = [
      'card_created' => 'success',
      'card_updated' => 'info',
      'card_deleted' => 'danger',
      'card_moved' => 'warning',
      'card_archived' => 'secondary',
      'comment_added' => 'primary',
      'board_created' => 'success',
      'board_updated' => 'warning',
      'board_archived' => 'secondary',
      'user_added' => 'info',
      'user_removed' => 'danger',
      'list_created' => 'success',
      'list_updated' => 'info',
      'list_deleted' => 'danger',
      'list_moved' => 'warning',
      'list_reordered' => 'info',
      'reminder_sent' => 'warning',
      'default' => 'secondary'
    ];

    return $colors[$action] ?? $colors['default'];
  }

  /**
   * Get action text
   */
  public static function getActionText($action)
  {
    $actions = [
      'card_created' => 'membuat card',
      'card_updated' => 'memperbarui card',
      'card_deleted' => 'menghapus card',
      'card_moved' => 'memindahkan card',
      'card_archived' => 'mengarsipkan card',
      'archive_card' => 'mengarsipkan card',
      'restore_card' => 'mengembalikan card',
      'delete_card' => 'menghapus permanen card',
      'comment_added' => 'menambah komentar',
      'comment_updated' => 'mengubah komentar',
      'comment_deleted' => 'menghapus komentar',
      'board_created' => 'membuat board',
      'board_updated' => 'mengubah board',
      'board_archived' => 'mengarsipkan board',
      'user_added' => 'ditambahkan pada board',
      'user_removed' => 'dihapus dari board',
      'board_member_added' => 'menambahkan anggota board',
      'board_member_removed' => 'menghapus anggota board',
      'role_updated' => 'memperbarui peran anggota',
      'list_created' => 'membuat list',
      'list_updated' => 'mengubah list',
      'list_deleted' => 'menghapus list',
      'list_moved' => 'memindahkan list',
      'list_reordered' => 'mengurutkan list',
      'archive_list' => 'mengarsipkan list',
      'restore_list' => 'mengembalikan list',
      'delete_list' => 'menghapus permanen list',
      'reminder_sent' => 'mengirim reminder',
      'user_mentioned' => 'menyebutkan Anda',
      'member_added' => 'ditambahkan sebagai member',
      'member_removed' => 'dihapus sebagai member'
    ];

    return $actions[$action] ?? 'melakukan aksi';
  }

  /**
   * Get default description
   */
  public static function getDefaultDescription($notification)
  {
    if ($notification->card) {
      return "in card: {$notification->card->title}";
    } elseif ($notification->board) {
      return "in board: {$notification->board->title}";
    }
    return '';
  }

  /**
   * Get action icon
   */
  public static function getActionIcon($action)
  {
    $icons = [
      'card_created' => 'plus',
      'card_updated' => 'edit',
      'card_deleted' => 'trash',
      'card_moved' => 'arrows-alt',
      'card_archived' => 'archive',
      'comment_added' => 'comment',
      'comment_updated' => 'comment-edit',
      'comment_deleted' => 'comment-slash',
      'board_created' => 'clipboard',
      'board_updated' => 'clipboard-check',
      'board_archived' => 'archive',
      'user_added' => 'user-plus',
      'user_removed' => 'user-minus',
      'list_created' => 'list',
      'list_updated' => 'list-alt',
      'list_deleted' => 'list-minus',
      'list_moved' => 'exchange-alt',
      'list_reordered' => 'sort',
      'reminder_sent' => 'bell',
      'user_mentioned' => 'at'
    ];

    return $icons[$action] ?? 'bell';
  }

  /**
   * Get action color
   */
  public static function getActionColor($action)
  {
    $colors = [
      'card_created' => 'success',
      'card_updated' => 'info',
      'card_deleted' => 'danger',
      'card_moved' => 'warning',
      'card_archived' => 'secondary',
      'comment_added' => 'primary',
      'comment_updated' => 'info',
      'comment_deleted' => 'danger',
      'board_created' => 'success',
      'board_updated' => 'warning',
      'board_archived' => 'secondary',
      'user_added' => 'success',
      'user_removed' => 'danger',
      'list_created' => 'success',
      'list_updated' => 'info',
      'list_deleted' => 'danger',
      'list_moved' => 'warning',
      'list_reordered' => 'info',
      'reminder_sent' => 'warning',
      'user_mentioned' => 'primary'
    ];

    return $colors[$action] ?? 'secondary';
  }

  /**
   * Get display name for user
   */
  public static function getDisplayName($user)
  {
    if (!$user) {
      return 'Sistem';
    }

    $firstName = trim($user->firstname ?? '');
    $lastName = trim($user->lastname ?? '');

    // If both first and last name are empty, check if it's a system username
    if (empty($firstName) && empty($lastName)) {
      // Check for system-related usernames
      if (in_array(strtolower($user->username ?? ''), ['system', 'bot', 'automated'])) {
        return 'Sistem';
      }
      return $user->username;
    }

    // Return full name
    return trim($firstName . ' ' . $lastName);
  }

  /**
   * Format notification description by removing username and adding HTML formatting
   * 
   * @param string $description The raw description from database
   * @param object $actor The user who performed the action
   * @return string Formatted HTML description
   */
  public static function formatDescription($description, $actor)
  {
    if (!$description) {
      return $description;
    }

    // Get actor's display name
    $actorName = self::getDisplayName($actor);

    // Remove the actor's name from the beginning of the description
    $formatted = $description;
    if (strpos($formatted, $actorName) === 0) {
      $formatted = trim(substr($formatted, strlen($actorName)));
    }

    // Pattern 1: Bold quoted text and remove the quotes
    // Example: updated card title "Old Title" to "New Title"
    // Result: updated card title <strong>Old Title</strong> to <strong>New Title</strong>
    $formatted = preg_replace('/"([^"]+)"/', '<strong>$1</strong>', $formatted);

    // Pattern 2: Bold dates
    // Example: set due date for card Title to Oct 21, 2025
    // Result: set due date for card Title to <strong>Oct 21, 2025</strong>
    $formatted = preg_replace('/\b([A-Z][a-z]{2} \d{1,2}, \d{4})\b/', '<strong>$1</strong>', $formatted);

    return $formatted;
  }

  /**
   * Format notification description with HTML formatting but keep the actor name
   * 
   * @param string $description The raw description from database (already includes actor name)
   * @return string Formatted HTML description
   */
  public static function formatDescriptionWithoutRemovingActor($description)
  {
    if (!$description) {
      return $description;
    }

    // Pattern 1: Bold quoted text and remove the quotes
    // Example: John Doe updated card title "Old Title" to "New Title"
    // Result: John Doe updated card title <strong>Old Title</strong> to <strong>New Title</strong>
    $formatted = preg_replace('/"([^"]+)"/', '<strong>$1</strong>', $description);

    // Pattern 2: Bold dates
    // Example: set due date for card Title to Oct 21, 2025
    // Result: set due date for card Title to <strong>Oct 21, 2025</strong>
    $formatted = preg_replace('/\b([A-Z][a-z]{2} \d{1,2}, \d{4})\b/', '<strong>$1</strong>', $formatted);

    return $formatted;
  }
}

