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
            'comment_added' => 'primary',
            'board_created' => 'success',
            'board_updated' => 'warning',
            'user_added' => 'info',
            'card_moved' => 'warning',
            'comment_updated' => 'info',
            'comment_deleted' => 'danger',
            'user_removed' => 'danger',
            'list_created' => 'success',
            'list_updated' => 'info',
            'list_deleted' => 'danger',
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
            'card_created' => 'created a card',
            'card_updated' => 'updated a card',
            'card_deleted' => 'deleted a card',
            'card_moved' => 'moved a card',
            'comment_added' => 'added a comment',
            'comment_updated' => 'updated a comment',
            'comment_deleted' => 'deleted a comment',
            'board_created' => 'created a board',
            'board_updated' => 'updated a board',
            'user_added' => 'was added to board',
            'user_removed' => 'was removed from board',
            'list_created' => 'created a list',
            'list_updated' => 'updated a list',
            'list_deleted' => 'deleted a list'
        ];
        
        return $actions[$action] ?? 'performed an action';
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
            'comment_added' => 'comment',
            'comment_updated' => 'comment-edit',
            'comment_deleted' => 'comment-slash',
            'board_created' => 'clipboard',
            'board_updated' => 'clipboard-check',
            'user_added' => 'user-plus',
            'user_removed' => 'user-minus',
            'list_created' => 'list',
            'list_updated' => 'list-alt',
            'list_deleted' => 'list-minus'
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
            'comment_added' => 'primary',
            'comment_updated' => 'info',
            'comment_deleted' => 'danger',
            'board_created' => 'success',
            'board_updated' => 'warning',
            'user_added' => 'success',
            'user_removed' => 'danger',
            'list_created' => 'success',
            'list_updated' => 'info',
            'list_deleted' => 'danger'
        ];
        
        return $colors[$action] ?? 'secondary';
    }

    /**
     * Get display name for user
     */
    public static function getDisplayName($user)
    {
        if (!$user) {
            return 'Admin MIS';
        }
        
        if ($user->username === 'msjit') {
            return 'Admin MIS';
        }
        
        $firstName = $user->firstname ?? '';
        $lastName = $user->lastname ?? '';
        
        if (empty($firstName) && empty($lastName)) {
            return 'Admin MIS';
        }
        
        return trim($firstName . ' ' . $lastName);
    }
}
