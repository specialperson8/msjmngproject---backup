<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class tabel_mis_intern_menu extends Seeder
{
  /**
   * Run the database seeds.
   *
   * Seeder untuk menu MIS Intern (sys_dmenu & sys_auth).
   * Dipisahkan dari DatabaseSeeder agar tidak mempengaruhi data bawaan project.
   *
   * Cara pakai:
   *   php artisan db:seed --class=tabel_mis_intern_menu
   */
  public function run(): void
  {
    // ── sys_dmenu ────────────────────────────────────────────────────────────
    $menuExists = DB::table('sys_dmenu')->where('dmenu', 'misint')->exists();
    if (!$menuExists) {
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
      $this->command->info('[MIS Intern] Menu ditambahkan ke sys_dmenu.');
    } else {
      $this->command->warn('[MIS Intern] Menu sudah ada di sys_dmenu. Dilewati.');
    }

    // ── sys_auth: admins ────────────────────────────────────────────────────
    $adminAuthExists = DB::table('sys_auth')
      ->where('dmenu', 'misint')
      ->where('idroles', 'admins')
      ->exists();

    if (!$adminAuthExists) {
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
      $this->command->info('[MIS Intern] Authorization admins ditambahkan ke sys_auth.');
    } else {
      $this->command->warn('[MIS Intern] Authorization admins sudah ada. Dilewati.');
    }

    // ── sys_auth: usersx ────────────────────────────────────────────────────
    $usersxAuthExists = DB::table('sys_auth')
      ->where('dmenu', 'misint')
      ->where('idroles', 'usersx')
      ->exists();

    if (!$usersxAuthExists) {
      DB::table('sys_auth')->insert([
        'idroles'     => 'usersx',
        'dmenu'       => 'misint',
        'gmenu'       => 'blankx',
        'add'         => '1',
        'edit'        => '1',
        'delete'      => '1',
        'approval'    => '0',
        'value'       => '0',
        'print'       => '0',
        'excel'       => '0',
        'pdf'         => '0',
        'rules'       => '0',
        'isactive'    => '1',
        'user_create' => 'system',
        'created_at'  => now(),
        'updated_at'  => now(),
      ]);
      $this->command->info('[MIS Intern] Authorization usersx ditambahkan ke sys_auth.');
    } else {
      $this->command->warn('[MIS Intern] Authorization usersx sudah ada. Dilewati.');
    }
  }
}