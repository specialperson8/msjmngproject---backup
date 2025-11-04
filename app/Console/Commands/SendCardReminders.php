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
        $this->info('Checking for cards that need reminder emails...');

        // Get all active cards with reminders set and not yet sent
        $cards = Card::where('isactive', '1')
            ->whereNotNull('due_date')
            ->whereNotNull('reminder')
            ->where('reminder', '!=', 'None')
            ->where('reminder_sent', false)
            ->with(['users', 'list.board'])
            ->get();

        $sentCount = 0;

        foreach ($cards as $card) {
            if ($this->shouldSendReminder($card)) {
                $this->sendReminderEmail($card);
                // Auto-disable reminder after sending (like Trello)
                $card->update([
                    'reminder' => null,
                    'reminder_sent' => true
                ]);
                $sentCount++;
                $this->info("Reminder sent for card: {$card->title}");
            }
        }

        $this->info("Total reminders sent: {$sentCount}");
        return Command::SUCCESS;
    }

    /**
     * Check if reminder should be sent based on due date and reminder setting
     */
    private function shouldSendReminder(Card $card): bool
    {
        $dueDate = Carbon::parse($card->due_date);
        $today = Carbon::today();
        
        $daysUntilDue = $today->diffInDays($dueDate, false);

        switch ($card->reminder) {
            case '1 day before':
                return $daysUntilDue <= 1 && $daysUntilDue >= 0;
            case '2 days before':
                return $daysUntilDue <= 2 && $daysUntilDue >= 0;
            case '3 days before':
                return $daysUntilDue <= 3 && $daysUntilDue >= 0;
            case '1 week before':
                return $daysUntilDue <= 7 && $daysUntilDue >= 0;
            default:
                return false;
        }
    }

    /**
     * Send reminder email to all card members
     */
    private function sendReminderEmail(Card $card)
    {
        $dueDate = Carbon::parse($card->due_date)->format('d F Y');
        $boardTitle = $card->list->board->title ?? 'Unknown Board';
        $listTitle = $card->list->title ?? 'Unknown List';

        foreach ($card->users as $user) {
            $emailData = [
                'title' => 'Card Reminder: ' . $card->title,
                'body' => "This is a reminder that the card \"{$card->title}\" in board \"{$boardTitle}\" (List: {$listTitle}) is due on {$dueDate}.",
                'card_title' => $card->title,
                'board_title' => $boardTitle,
                'list_title' => $listTitle,
                'due_date' => $dueDate,
                'reminder_type' => $card->reminder,
                'description' => $card->description ?? 'No description provided',
            ];

            try {
                Mail::to($user->email)->send(new NotifikasiEmail($emailData));
            } catch (\Exception $e) {
                $this->error("Failed to send email to {$user->email}: " . $e->getMessage());
            }
        }
    }
}
