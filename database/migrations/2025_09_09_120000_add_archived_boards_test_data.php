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
        // Insert archived boards for testing
        $userId = DB::table('users')->where('username', 'msjit')->first()->id ?? 1;
        $username = 'msjit';

        // Board 1
        $boardId1 = DB::table('boards')->insertGetId([
            'title' => '2025 - Purchasing',
            'image_path' => 'bg-gradient-info',
            'isactive' => '0',
            'created_at' => now(),
            'updated_at' => now()->subDays(5),
            'user_create' => $username,
            'user_update' => $username
        ]);

        DB::table('board_user')->insert([
            'board_id' => $boardId1,
            'user_id' => $userId,
            'role_in_board' => 'admin',
            'isactive' => '1',
            'created_at' => now(),
            'updated_at' => now(),
            'user_create' => $username,
            'user_update' => $username
        ]);

        // Board 2
        $boardId2 = DB::table('boards')->insertGetId([
            'title' => '2025 - Marketing',
            'image_path' => 'bg-gradient-warning',
            'isactive' => '0',
            'created_at' => now(),
            'updated_at' => now()->subDays(10),
            'user_create' => $username,
            'user_update' => $username
        ]);

        DB::table('board_user')->insert([
            'board_id' => $boardId2,
            'user_id' => $userId,
            'role_in_board' => 'admin',
            'isactive' => '1',
            'created_at' => now(),
            'updated_at' => now(),
            'user_create' => $username,
            'user_update' => $username
        ]);

        // Board 3
        $boardId3 = DB::table('boards')->insertGetId([
            'title' => '2024 - Purchasing',
            'image_path' => 'bg-gradient-success',
            'isactive' => '0',
            'created_at' => now(),
            'updated_at' => now()->subDays(30),
            'user_create' => $username,
            'user_update' => $username
        ]);

        DB::table('board_user')->insert([
            'board_id' => $boardId3,
            'user_id' => $userId,
            'role_in_board' => 'admin',
            'isactive' => '1',
            'created_at' => now(),
            'updated_at' => now(),
            'user_create' => $username,
            'user_update' => $username
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove test archived boards
        DB::table('boards')->where('isactive', '0')->where('user_create', 'msjit')->delete();
    }
};
