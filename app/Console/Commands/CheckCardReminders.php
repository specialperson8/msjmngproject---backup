<?php

namespace App\Console\Commands;

use App\Models\Activity;
use App\Models\Card;
use App\Models\User;
use App\Http\Controllers\NotificationsController;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class CheckCardReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminders:check {--test : Run in test mode (ignore time window check)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for card reminders and send notifications';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $testMode = $this->option('test');
        
        if ($testMode) {
            $this->warn('Running in TEST MODE - Time window check disabled');
        }
        
        $this->info('Checking for card reminders...');
        
        $now = Carbon::now();
        $remindersSent = 0;

        // Get all active cards with reminders and due dates
        $cards = Card::where('isactive', '1')
            ->whereNotNull('reminder_days_before')
            ->whereNotNull('due_date')
            ->with(['list.board', 'users', 'creator'])
            ->get();

        $this->info("Found {$cards->count()} cards with reminders");

        foreach ($cards as $card) {
            try {
                // Calculate the reminder datetime
                $dueDate = Carbon::parse($card->due_date);
                $reminderDate = $dueDate->copy()->subDays($card->reminder_days_before)->setTime(9, 0, 0);

                // Check if we should send reminder now
                // In test mode, skip time window check
                // In production mode, send if current time is between reminder time and 1 hour after
                $reminderEndTime = $reminderDate->copy()->addHour();
                
                $shouldSendReminder = $testMode || $now->between($reminderDate, $reminderEndTime);

                if ($shouldSendReminder) {
                    if ($testMode) {
                        $this->line("  - [TEST] Reminder date: {$reminderDate->format('Y-m-d H:i')} (would send between {$reminderDate->format('H:i')} - {$reminderEndTime->format('H:i')})");
                    }
                    // Check if reminder was already sent today for this card (skip in test mode)
                    if (!$testMode) {
                        $alreadySent = \App\Models\Activity::where('card_id', $card->id)
                            ->where('action', 'reminder_sent')
                            ->whereDate('created_at', $now->toDateString())
                            ->exists();

                        if ($alreadySent) {
                            $this->line("  - Reminder already sent for card: {$card->title}");
                            continue;
                        }
                    } else {
                        $this->line("  - [TEST] Skipping duplicate check");
                    }

                    // Get card creator
                    $creator = User::where('username', $card->user_create)->first();
                    
                    // Get all card members (users)
                    $members = $card->users;
                    
                    // Combine creator and members (remove duplicates)
                    $usersToNotify = collect();
                    
                    if ($creator) {
                        $usersToNotify->push($creator);
                    }
                    
                    foreach ($members as $member) {
                        if (!$usersToNotify->contains('id', $member->id)) {
                            $usersToNotify->push($member);
                        }
                    }

                    // Send notification to each user
                    foreach ($usersToNotify as $user) {
                        $description = "Reminder: Card \"{$card->title}\" is due on " . 
                                     $dueDate->format('M d, Y') . 
                                     " ({$card->reminder_days_before} " . 
                                     ($card->reminder_days_before == 1 ? 'day' : 'days') . " notice)";

                        // Create notification directly with 'system' as user_create
                        $activity = \App\Models\Activity::create([
                            'user_id' => $user->id,
                            'board_id' => $card->list->board_id,
                            'card_id' => $card->id,
                            'action' => 'reminder_sent',
                            'description' => $description,
                            'data' => json_encode([
                                'card_title' => $card->title,
                                'due_date' => $dueDate->format('Y-m-d'),
                                'reminder_days_before' => $card->reminder_days_before,
                            ]),
                            'is_read' => false,
                            'isactive' => '1',
                            'user_create' => 'system',
                            'user_update' => '',
                        ]);

                        // Send email notification
                        if ($activity) {
                            try {
                                $this->sendReminderEmail($user, $card, $dueDate, $card->reminder_days_before);
                            } catch (\Exception $e) {
                                Log::error("Failed to send reminder email to user {$user->id}: " . $e->getMessage());
                            }
                        }

                        $remindersSent++;
                    }

                    $this->info("  ✓ Sent reminder for card: {$card->title} to {$usersToNotify->count()} user(s)");
                }
            } catch (\Exception $e) {
                $this->error("  ✗ Error processing card {$card->id}: {$e->getMessage()}");
                Log::error("Error in CheckCardReminders for card {$card->id}: " . $e->getMessage());
            }
        }

        $this->info("Reminder check complete. Sent {$remindersSent} notification(s).");
        
        return 0;
    }

    /**
     * Send reminder email notification
     */
    private function sendReminderEmail($user, $card, $dueDate, $daysBefore)
    {
        try {
            // Validate email
            if (!$user || !filter_var($user->email, FILTER_VALIDATE_EMAIL)) {
                return;
            }

            $boardName = optional($card->list->board)->title ?? 'Board';
            $cardTitle = $card->title;
            
            $subject = 'Card Reminder: ' . $cardTitle;
            $title = 'Card Due Soon - ' . $cardTitle;
            $message = "This is a reminder that the card \"{$cardTitle}\" is due on " . 
                      $dueDate->format('M d, Y') . 
                      " ({$daysBefore} " . ($daysBefore == 1 ? 'day' : 'days') . " notice).";
            
            $actionUrl = url('/boards/show/' . $card->list->board_id);

            $user->notify(new \App\Notifications\ActivityNotification([
                'action' => 'due_date', // Add action type for preference checking
                'subject' => $subject,
                'title' => $title,
                'message' => $message,
                'action_text' => 'View Card',
                'action_url' => $actionUrl,
                'board_name' => $boardName,
                'card_title' => $cardTitle,
                'actor_name' => 'System',
            ]));

            $this->line("  - Email sent to {$user->email}");
        } catch (\Throwable $e) {
            Log::error('Failed sending reminder email: ' . $e->getMessage(), [
                'user_id' => $user->id ?? null,
                'card_id' => $card->id ?? null
            ]);
        }
    }
}
