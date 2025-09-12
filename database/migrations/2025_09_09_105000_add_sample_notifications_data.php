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
    // public function up(): void
    // {
    //     // Get existing users and boards
    //     $users = DB::table('users')->where('isactive', '1')->get();
    //     $boards = DB::table('boards')->where('isactive', '1')->get();
    //     $cards = DB::table('cards')->where('isactive', '1')->get();

    //     if ($users->count() > 0 && $boards->count() > 0) {
    //         $notifications = [];
    //         $now = now();

    //         // Sample notifications for different activities
    //         $activities = [
    //             [
    //                 'user_id' => $users->first()->id,
    //                 'board_id' => $boards->first()->id,
    //                 'card_id' => $cards->isNotEmpty() ? $cards->first()->id : null,
    //                 'action' => 'card_created',
    //                 'description' => 'Created a new card "Website Redesign" in TO DO list',
    //                 'data' => json_encode(['card_title' => 'Website Redesign', 'list_name' => 'TO DO']),
    //                 'is_read' => false,
    //                 'read_at' => null,
    //                 'isactive' => '1',
    //                 'created_at' => $now->subMinutes(5),
    //                 'updated_at' => $now->subMinutes(5),
    //                 'user_create' => 'system',
    //                 'user_update' => ''
    //             ],
    //             [
    //                 'user_id' => $users->skip(1)->first()->id ?? $users->first()->id,
    //                 'board_id' => $boards->first()->id,
    //                 'card_id' => $cards->isNotEmpty() ? $cards->first()->id : null,
    //                 'action' => 'comment_added',
    //                 'description' => 'Added a comment on "Website Redesign"',
    //                 'data' => json_encode(['comment' => 'This looks great! Let\'s proceed with this design.']),
    //                 'is_read' => false,
    //                 'read_at' => null,
    //                 'isactive' => '1',
    //                 'created_at' => $now->subMinutes(15),
    //                 'updated_at' => $now->subMinutes(15),
    //                 'user_create' => 'system',
    //                 'user_update' => ''
    //             ],
    //             [
    //                 'user_id' => $users->first()->id,
    //                 'board_id' => $boards->first()->id,
    //                 'card_id' => null,
    //                 'action' => 'user_added',
    //                 'description' => 'Was added to the board as a team member',
    //                 'data' => json_encode(['role' => 'member']),
    //                 'is_read' => true,
    //                 'read_at' => $now->subMinutes(30),
    //                 'isactive' => '1',
    //                 'created_at' => $now->subMinutes(30),
    //                 'updated_at' => $now->subMinutes(30),
    //                 'user_create' => 'system',
    //                 'user_update' => ''
    //             ],
    //             [
    //                 'user_id' => $users->skip(2)->first()->id ?? $users->first()->id,
    //                 'board_id' => $boards->first()->id,
    //                 'card_id' => null,
    //                 'action' => 'list_created',
    //                 'description' => 'Created a new list "In Progress" on the board',
    //                 'data' => json_encode(['list_name' => 'In Progress']),
    //                 'is_read' => false,
    //                 'read_at' => null,
    //                 'isactive' => '1',
    //                 'created_at' => $now->subHours(1),
    //                 'updated_at' => $now->subHours(1),
    //                 'user_create' => 'system',
    //                 'user_update' => ''
    //             ],
    //             [
    //                 'user_id' => $users->first()->id,
    //                 'board_id' => $boards->first()->id,
    //                 'card_id' => $cards->isNotEmpty() && $cards->count() > 1 ? $cards->skip(1)->first()->id : null,
    //                 'action' => 'card_moved',
    //                 'description' => 'Moved card "Database Setup" from TO DO to In Progress',
    //                 'data' => json_encode(['from_list' => 'TO DO', 'to_list' => 'In Progress']),
    //                 'is_read' => true,
    //                 'read_at' => $now->subHours(2),
    //                 'isactive' => '1',
    //                 'created_at' => $now->subHours(2),
    //                 'updated_at' => $now->subHours(2),
    //                 'user_create' => 'system',
    //                 'user_update' => ''
    //             ],
    //             [
    //                 'user_id' => $users->skip(1)->first()->id ?? $users->first()->id,
    //                 'board_id' => $boards->skip(1)->first()->id ?? $boards->first()->id,
    //                 'card_id' => null,
    //                 'action' => 'board_updated',
    //                 'description' => 'Updated board settings and description',
    //                 'data' => json_encode(['changes' => ['description', 'visibility']]),
    //                 'is_read' => false,
    //                 'read_at' => null,
    //                 'isactive' => '1',
    //                 'created_at' => $now->subHours(3),
    //                 'updated_at' => $now->subHours(3),
    //                 'user_create' => 'system',
    //                 'user_update' => ''
    //             ],
    //             [
    //                 'user_id' => $users->skip(2)->first()->id ?? $users->first()->id,
    //                 'board_id' => $boards->first()->id,
    //                 'card_id' => $cards->isNotEmpty() ? $cards->first()->id : null,
    //                 'action' => 'comment_updated',
    //                 'description' => 'Updated a comment on "Website Redesign"',
    //                 'data' => json_encode(['comment' => 'Updated: This looks great! Let\'s proceed with this design and add more details.']),
    //                 'is_read' => true,
    //                 'read_at' => $now->subHours(4),
    //                 'isactive' => '1',
    //                 'created_at' => $now->subHours(4),
    //                 'updated_at' => $now->subHours(4),
    //                 'user_create' => 'system',
    //                 'user_update' => ''
    //             ],
    //             [
    //                 'user_id' => $users->first()->id,
    //                 'board_id' => $boards->first()->id,
    //                 'card_id' => null,
    //                 'action' => 'board_created',
    //                 'description' => 'Created a new board for the project',
    //                 'data' => json_encode(['board_name' => $boards->first()->title]),
    //                 'is_read' => true,
    //                 'read_at' => $now->subDays(1),
    //                 'isactive' => '1',
    //                 'created_at' => $now->subDays(1),
    //                 'updated_at' => $now->subDays(1),
    //                 'user_create' => 'system',
    //                 'user_update' => ''
    //             ]
    //         ];

    //         // Insert sample notifications
    //         foreach ($activities as $activity) {
    //             DB::table('activities')->insert($activity);
    //         }
    //     }
    // }

    // /**
    //  * Reverse the migrations.
    //  */
    // public function down(): void
    // {
    //     // Delete sample notifications
    //     DB::table('activities')->where('user_create', 'system')->delete();
    // }
};
