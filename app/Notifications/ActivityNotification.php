<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class ActivityNotification extends Notification
{
    public function __construct(public array $data) {}

    public function via(object $notifiable): array
    {
        // Check if user wants email notifications for this action type
        $action = $this->data['action'] ?? null;
        
        if ($action && method_exists($notifiable, 'wantsNotificationFor')) {
            if (!$notifiable->wantsNotificationFor($action)) {
                // User has disabled email notifications for this action
                return [];
            }
        }
        
        // kirim langsung via email (tanpa antrian)
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $subject = $this->data['subject'] ?? 'Notifikasi';
        return (new MailMessage)
            ->subject($subject)
            ->view('emails.notifikasi', [
                'subject'    => $subject,
                'title'      => $this->data['title'] ?? null,
                'pesan'      => $this->data['message'] ?? null,
                'actionText' => $this->data['action_text'] ?? 'Lihat',
                'actionUrl'  => $this->data['action_url'] ?? null,
                'boardName'  => $this->data['board_name'] ?? null,
                'cardTitle'  => $this->data['card_title'] ?? null,
                'actorName'  => $this->data['actor_name'] ?? null,
            ]);
    }
    
}
