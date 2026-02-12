<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class tabel_mis_intern_menu extends Seeder
{
  /**
   * Run the database seeds.
   *
   * Seeder untuk menu MIS Intern (sys_dmenu & sys_auth).
   */
  public function run(): void
  {
    // Cek apakah menu misint sudah ada
    $exists = DB::table('sys_dmenu')->where('dmenu', 'misint')->first();
    if ($exists) {
      $this->command->warn('Menu MIS Intern (misint) sudah ada di sys_dmenu. Dilewati.');
      return;
    }

    // Insert menu MIS Intern ke sys_dmenu
    DB::table('sys_dmenu')->insert([
      'dmenu'       => 'misint',
      'gmenu'       => 'blankx',
      'urut'        => 5,
      'name'        => 'MIS Intern',
      'icon'        => 'ni-single-02',
      'url'         => 'misintern',
      'tabel'       => 'intern_tasks',
      'where'       => '',
      'layout'      => 'manual',
      'sub'         => '',
      'show'        => '1',
      'js'          => '1',
      'notif'       => '',
      'isactive'    => '1',
      'user_create' => 'system',
      'created_at'  => now(),
      'updated_at'  => now(),
    ]);

    $this->command->info('Menu MIS Intern berhasil ditambahkan ke sys_dmenu.');

    // Insert authorization untuk role admin
    $adminRole = DB::table('sys_roles')->where('idroles', 'admins')->first();
    if ($adminRole) {
      $authExists = DB::table('sys_auth')->where('dmenu', 'misint')->where('idroles', 'admins')->first();
      if (!$authExists) {
        DB::table('sys_auth')->insert([
          'idroles'     => 'admins',
          'dmenu'       => 'misint',
          'gmenu'       => 'blankx',
          'add'         => '1',
          'edit'        => '1',
          'delete'      => '1',
          'approval'    => '1',
          'value'       => '1',
          'print'       => '1',
          'excel'       => '1',
          'pdf'         => '1',
          'rules'       => '1',
          'isactive'    => '1',
          'user_create' => 'system',
          'created_at'  => now(),
          'updated_at'  => now(),
        ]);

        $this->command->info('Authorization admin untuk MIS Intern berhasil ditambahkan ke sys_auth.');
      }
    }
  }
}