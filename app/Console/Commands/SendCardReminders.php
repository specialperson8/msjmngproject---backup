<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Card;
use App\Models\User;
use App\Mail\NotifikasiEmail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class SendCardReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminders:send';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send email reminders for cards based on their due dates and reminder settings';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('===========================================');
        $this->info('Checking for cards that need reminder emails...');
        $this->info('Current time: ' . now()->format('Y-m-d H:i:s'));
        $this->info('===========================================');

        // Get all active cards with reminders set and not yet sent
        $cards = Card::where('isactive', '1')
            ->whereNotNull('due_date')
            ->whereNotNull('reminder')
            ->where('reminder', '!=', 'None')
            ->where('reminder_sent', false)
            ->with(['users', 'list.board'])
            ->get();

        $this->info("Found {$cards->count()} card(s) with active reminders");

        $sentCount = 0;
        $skippedCount = 0;

        foreach ($cards as $card) {
            $dueDate = \Carbon\Carbon::parse($card->due_date)->format('Y-m-d');
            $daysUntil = \Carbon\Carbon::today()->diffInDays($card->due_date, false);
            
            $this->line("Checking: {$card->title} | Due: {$dueDate} | Days until due: {$daysUntil} | Reminder: {$card->reminder}");
            
            if ($this->shouldSendReminder($card)) {
                $this->sendReminderEmail($card);
                // Tandai reminder sudah dikirim (keep reminder value untuk record)
                $card->update([
                    'reminder_sent' => true
                ]);
                $sentCount++;
                $this->info("✓ Reminder sent for card: {$card->title} (Reminder: {$card->reminder})");
            } else {
                $skippedCount++;
                $this->line("  → Skipped (not yet time to send)");
            }
        }

        $this->info('===========================================');
        $this->info("Summary:");
        $this->info("  - Total checked: {$cards->count()}");
        $this->info("  - Reminders sent: {$sentCount}");
        $this->info("  - Skipped: {$skippedCount}");
        $this->info('===========================================');
        
        return Command::SUCCESS;
    }

    /**
     * Check if reminder should be sent based on due date and reminder setting
     * Reminder akan dikirim TEPAT pada hari yang ditentukan (exact match)
     */
    private function shouldSendReminder(Card $card): bool
    {
        $dueDate = Carbon::parse($card->due_date)->startOfDay();
        $today = Carbon::today()->startOfDay();
        
        // Hitung selisih hari (positif = masa depan, negatif = masa lalu)
        $daysUntilDue = $today->diffInDays($dueDate, false);

        // Reminder dikirim TEPAT pada hari yang ditentukan
        switch ($card->reminder) {
            case '1 day before':
                // Kirim reminder tepat 1 hari sebelum due date
                return $daysUntilDue == 1;
            case '2 days before':
                // Kirim reminder tepat 2 hari sebelum due date
                return $daysUntilDue == 2;
            case '3 days before':
                // Kirim reminder tepat 3 hari sebelum due date
                return $daysUntilDue == 3;
            case '1 week before':
                // Kirim reminder tepat 7 hari sebelum due date
                return $daysUntilDue == 7;
            default:
                return false;
        }
    }

    /**
     * Send reminder email to:
     * 1. User yang set reminder (user_update)
     * 2. Semua members di card
     * (with duplicate prevention)
     */
    private function sendReminderEmail(Card $card)
    {
        $dueDate = Carbon::parse($card->due_date)->format('d F Y');
        $dueDatetime = Carbon::parse($card->due_date)->format('d M Y, H:i');
        $boardTitle = $card->list->board->title ?? 'Unknown Board';
        $listTitle = $card->list->title ?? 'Unknown List';
        
        // Buat URL ke card
        $cardUrl = url("/board/{$card->list->board_id}?card={$card->id}");

        // Kumpulkan semua recipients (user yang set reminder + card members)
        $recipients = collect();
        
        // 1. Add user yang set reminder (user_update)
        if (!empty($card->user_update)) {
            $reminderSetter = User::find($card->user_update);
            if ($reminderSetter && !empty($reminderSetter->email)) {
                $recipients->push($reminderSetter);
            }
        }
        
        // 2. Add semua card members
        foreach ($card->users as $member) {
            if (!empty($member->email)) {
                $recipients->push($member);
            }
        }
        
        // Remove duplicates berdasarkan email
        $recipients = $recipients->unique('email');
        
        if ($recipients->isEmpty()) {
            $this->warn("  ⚠ No recipients found for card: {$card->title}");
            return;
        }
        
        $this->info("  📧 Sending to " . $recipients->count() . " recipient(s)...");

        // Send email ke setiap recipient
        foreach ($recipients as $user) {
            // Format pesan sesuai template notifikasi.blade.php
            $pesan = "Pengingat: Kartu \"{$card->title}\" akan jatuh tempo pada {$dueDatetime}.\n\n";
            $pesan .= "List: {$listTitle}\n";
            $pesan .= "Pengingat: {$card->reminder}";
            
            if (!empty($card->description)) {
                $pesan .= "\n\nDeskripsi:\n" . strip_tags($card->description);
            }

            try {
                Mail::to($user->email)->send(new NotifikasiEmail([
                    'pesan' => $pesan,
                    'title' => '⏰ Pengingat Kartu: ' . $card->title,
                    'boardName' => $boardTitle,
                    'cardTitle' => $card->title,
                    'actionUrl' => $cardUrl,
                    'actionText' => 'Lihat Kartu',
                    'actorName' => null, // Ini dari sistem, bukan user
                ]));
                
                $this->info("     ✓ Email sent to {$user->email} ({$user->name})");
            } catch (\Exception $e) {
                $this->error("     ✗ Failed to send email to {$user->email}: " . $e->getMessage());
            }
        }
    }
}
