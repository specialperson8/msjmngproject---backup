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
        // Get admin role ID (menggunakan 'admins')
        $adminRole = DB::table('sys_roles')->where('idroles', 'admins')->first();
        $adminRoleId = $adminRole ? $adminRole->idroles : null;

        // Insert MIS Intern menu item (if not exists)
        $misMenu = DB::table('sys_dmenu')->where('dmenu', 'misint')->first();
        if (!$misMenu) {
            DB::table('sys_dmenu')->insert([
                'dmenu' => 'misint',
                'gmenu' => 'blankx', // Menu tanpa group (standalone)
                'urut' => 5,
                'name' => 'MIS Intern',
                'icon' => 'ni-single-02',
                'url' => 'misintern',
                'tabel' => 'intern_tasks',
                'layout' => 'manual',
                'sub' => null,
                'show' => '1',
                'js' => '1',
                'isactive' => '1',
                'user_create' => 'system',
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }

        // Insert authorization ONLY for admin role
        if ($adminRoleId) {
            $authExists = DB::table('sys_auth')->where('dmenu', 'misint')->where('idroles', $adminRoleId)->first();
            if (!$authExists) {
                DB::table('sys_auth')->insert([
                    'idroles' => $adminRoleId,
                    'dmenu' => 'misint',
                    'gmenu' => 'blankx',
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
                    'user_create' => 'system',
                    'created_at' => now(),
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
        // Remove MIS Intern menu and authorization
        DB::table('sys_auth')->where('dmenu', 'misint')->delete();
        DB::table('sys_dmenu')->where('dmenu', 'misint')->delete();
    }
};
