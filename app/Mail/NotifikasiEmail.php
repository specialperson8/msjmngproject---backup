<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotifikasiEmail extends Mailable
{
    use Queueable, SerializesModels;
    public $data;

    /**
     * Create a new message instance.
     * @param mixed $data - bisa string atau array
     */
    public function __construct($data)
    {
        // Support backward compatibility: jika string, convert ke array
        if (is_string($data)) {
            $this->data = ['pesan' => $data];
        } else {
            $this->data = $data;
        }
    }

    public function build()
    {
        $subject = $this->data['title'] ?? 'Notifikasi Sistem';
        
        return $this->subject($subject)
                    ->view('emails.notifikasi')
                    ->with($this->data);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = $this->data['title'] ?? 'Notifikasi Email';
        
        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.notifikasi',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
