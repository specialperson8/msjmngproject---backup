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
        // Get first available role for authorization
        $firstRole = DB::table('sys_roles')->first();
        $roleId = $firstRole ? $firstRole->idroles : null;
        
        // Insert into sys_gmenu for System group (if not exists)
        $systemGroup = DB::table('sys_gmenu')->where('gmenu', 'system')->first();
        if (!$systemGroup) {
            DB::table('sys_gmenu')->insert([
                'gmenu' => 'system',
                'urut' => 1,
                'name' => 'System',
                'icon' => 'fas fa-cogs',
                'isactive' => '1',
                'user_create' => 'system'
            ]);
        }

        // Insert notifications menu item (if not exists)
        $notificationMenu = DB::table('sys_dmenu')->where('dmenu', 'notifx')->first();
        if (!$notificationMenu) {
            DB::table('sys_dmenu')->insert([
                'dmenu' => 'notifx',
                'gmenu' => 'system',
                'urut' => 10,
                'name' => 'Notifications',
                'icon' => 'fas fa-bell',
                'url' => 'notifications',
                'tabel' => 'activities',
                'layout' => 'manual',
                'sub' => null,
                'show' => '1',
                'js' => '1',
                'isactive' => '1',
                'user_create' => 'system'
            ]);
        } else {
            // Update existing menu item
            DB::table('sys_dmenu')->where('dmenu', 'notifx')->update([
                'name' => 'Notifications',
                'icon' => 'fas fa-bell',
                'url' => 'notifications',
                'tabel' => 'activities',
                'layout' => 'manual',
                'isactive' => '1'
            ]);
        }

        // Insert authorization for available role (if role exists and auth doesn't exist)
        if ($roleId) {
            $authExists = DB::table('sys_auth')->where('dmenu', 'notifx')->where('idroles', $roleId)->first();
            if (!$authExists) {
                DB::table('sys_auth')->insert([
                    'idroles' => $roleId,
                    'dmenu' => 'notifx',
                    'gmenu' => 'system',
                    'add' => '1',
                    'edit' => '1',
                    'delete' => '1',
                    'approval' => '1',
                    'value' => '1',
                    'print' => '1',
                    'excel' => '1',
                    'pdf' => '1',
                    'rules' => '1',
                    'isactive' => '1',
                    'user_create' => 'system'
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove notifications menu and authorization
        DB::table('sys_auth')->where('dmenu', 'notifx')->delete();
        DB::table('sys_dmenu')->where('dmenu', 'notifx')->delete();
    }
};
