<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class tabel_boards extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    DB::table('boards')->insert([
      [
        'title'       => '2025 - Purchasing',
        'image_path'  => null,
        'user_create' => 'msjit',
      ],
      [
        'title'       => '2024 - Purchasing',
        'image_path'  => null,
        'user_create' => 'system',
      ],
      [
        'title'       => '2025 - Marketing',
        'image_path'  => null,
        'user_create' => 'system',
      ],
    ]);
  }
}
