<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Create a sample archived board if no boards exist
        $existingBoards = DB::table('boards')->count();
        
        if ($existingBoards === 0) {
            // Insert sample boards first
            $boardId1 = DB::table('boards')->insertGetId([
                'title' => '2025 - Purchasing',
                'image_path' => 'bg-gradient-primary',
                'isactive' => '0', // This will be archived
                'user_create' => 'admin',
                'user_update' => 'admin',
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(1),
            ]);

            $boardId2 = DB::table('boards')->insertGetId([
                'title' => '2025 - Marketing',
                'image_path' => 'bg-gradient-warning',
                'isactive' => '0', // This will be archived
                'user_create' => 'admin',
                'user_update' => 'admin',
                'created_at' => now()->subWeek(),
                'updated_at' => now()->subDays(2),
            ]);

            $boardId3 = DB::table('boards')->insertGetId([
                'title' => '2024 - Purchasing',
                'image_path' => 'bg-gradient-success',
                'isactive' => '0', // This will be archived
                'user_create' => 'admin',
                'user_update' => 'admin',
                'created_at' => now()->subWeeks(4),
                'updated_at' => now()->subWeeks(1),
            ]);

            // Find admin user (assuming user with username 'admin' exists)
            $adminUser = DB::table('users')->where('username', 'admin')->first();
            
            if ($adminUser) {
                // Add admin user to boards with admin role
                $boards = [$boardId1, $boardId2, $boardId3];
                
                foreach ($boards as $boardId) {
                    DB::table('board_user')->insert([
                        'board_id' => $boardId,
                        'user_id' => $adminUser->id,
                        'role_in_board' => 'admin',
                        'isactive' => '1', // Keep user-board relationship active so user can see in archives
                        'user_create' => 'admin',
                        'user_update' => 'admin',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        } else {
            // If boards exist, just archive one of them for testing
            $firstBoard = DB::table('boards')->where('isactive', '1')->first();
            if ($firstBoard) {
                DB::table('boards')
                    ->where('id', $firstBoard->id)
                    ->update([
                        'isactive' => '0',
                        'user_update' => 'system',
                        'updated_at' => now()
                    ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove sample archived boards
        DB::table('boards')->whereIn('title', [
            '2025 - Purchasing',
            '2025 - Marketing', 
            '2024 - Purchasing'
        ])->where('user_create', 'admin')->delete();
    }
};
