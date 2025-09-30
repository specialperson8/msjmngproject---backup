<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Card;
use App\Models\User;

class UpdateCardCreators extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cards:update-creators';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update existing cards to set user_id based on user_create';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting to update card creators...');
        
        $cards = Card::whereNull('user_id')->get();
        $updated = 0;
        
        foreach ($cards as $card) {
            if ($card->user_create) {
                $user = User::find($card->user_create);
                if ($user) {
                    $card->user_id = $user->id;
                    $card->save();
                    $updated++;
                    $this->line("Updated card {$card->id} with creator {$user->id}");
                } else {
                    $this->warn("User not found for card {$card->id} with user_create {$card->user_create}");
                }
            } else {
                $this->warn("Card {$card->id} has no user_create");
            }
        }
        
        $this->info("Updated {$updated} cards successfully.");
        return 0;
    }
}
