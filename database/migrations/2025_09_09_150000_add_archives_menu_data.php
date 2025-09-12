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
  //     // Get first available role for authorization
  //     $firstRole = DB::table('sys_roles')->first();
  //     $roleId = $firstRole ? $firstRole->idroles : null;

  //     // Check if Archives menu already exists
  //     $existingArchivesMenu = DB::table('sys_dmenu')->where('url', 'archives')->first();

  //     if (!$existingArchivesMenu) {
  //         // Insert Archives menu data
  //         DB::table('sys_dmenu')->insert([
  //             'gmenu' => 'blankx',
  //             'dmenu' => 'archiv',
  //             'name' => 'Archives',
  //             'url' => 'archives',
  //             'urut' => 3,
  //             'icon' => 'fas fa-archive',
  //             'tabel' => 'boards',
  //             'layout' => 'manual',
  //             'show' => '1',
  //             'js' => '1',
  //             'isactive' => '1',
  //             'user_create' => 'system',
  //             'user_update' => '',
  //             'created_at' => now(),
  //             'updated_at' => now(),
  //         ]);
  //     }

  //     // Insert authorization for available role (if role exists and auth doesn't exist)
  //     if ($roleId) {
  //         $existingArchivesAuth = DB::table('sys_auth')
  //             ->where('gmenu', 'KNB')
  //             ->where('dmenu', 'archiv')
  //             ->where('idroles', $roleId)
  //             ->first();

  //         if (!$existingArchivesAuth) {
  //             // Insert Archives authorization for available role
  //             DB::table('sys_auth')->insert([
  //                 'gmenu' => 'blankx',
  //                 'dmenu' => 'archiv',
  //                 'idroles' => $roleId,
  //                 'add' => '1',
  //                 'edit' => '1',
  //                 'delete' => '1',
  //                 'approval' => '0',
  //                 'value' => '0',
  //                 'print' => '1',
  //                 'excel' => '1',
  //                 'pdf' => '1',
  //                 'rules' => '0',
  //                 'isactive' => '1',
  //                 'user_create' => 'system',
  //                 'user_update' => '',
  //                 'created_at' => now(),
  //                 'updated_at' => now(),
  //             ]);
  //         }
  //     }
  // }

  // /**
  //  * Reverse the migrations.
  //  */
  // public function down(): void
  // {
  //     // Remove Archives authorization
  //     DB::table('sys_auth')
  //         ->where('gmenu', 'blankx')
  //         ->where('dmenu', 'archiv')
  //         ->delete();

  //     // Remove Archives menu
  //     DB::table('sys_dmenu')->where('url', 'archives')->delete();
  // }
};
