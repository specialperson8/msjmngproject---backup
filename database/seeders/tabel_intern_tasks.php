<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class tabel_intern_tasks extends Seeder
{
  /**
   * Run the database seeds.
   *
   * Seeder untuk tabel intern_tasks.
   * Pastikan data boards, lists, dan cards sudah ada sebelum menjalankan seeder ini.
   */
  public function run(): void
  {
    // Ambil board pertama yang enable_mis = true
    $board = DB::table('boards')->where('enable_mis', true)->first();

    if (!$board) {
      $this->command->warn('Tidak ada board dengan enable_mis = true. Seeder intern_tasks dilewati.');
      return;
    }

    // Ambil list pertama dari board tersebut
    $list = DB::table('lists')->where('board_id', $board->id)->first();

    if (!$list) {
      $this->command->warn("Tidak ada list di board '{$board->title}'. Seeder intern_tasks dilewati.");
      return;
    }

    // Ambil card-card dari list tersebut
    $cards = DB::table('cards')->where('list_id', $list->id)->get();

    if ($cards->isEmpty()) {
      $this->command->warn("Tidak ada card di list '{$list->title}'. Seeder intern_tasks dilewati.");
      return;
    }

    $sampleTasks = [
      [
        'website'  => 'https://spunindo.com',
        'uraian'   => 'Melakukan pengecekan tampilan website utama perusahaan dan dokumentasi bug yang ditemukan.',
        'deadline' => now()->addDays(7)->toDateString(),
        'status'   => 'Belum Mulai',
        'catatan'  => 'Prioritas tinggi, laporkan ke mentor setelah selesai.',
      ],
      [
        'website'  => 'https://portal.spunindo.com',
        'uraian'   => 'Update data inventory pada portal internal sesuai dengan data terbaru dari gudang.',
        'deadline' => now()->addDays(14)->toDateString(),
        'status'   => 'Sedang Dikerjakan',
        'catatan'  => 'Koordinasi dengan tim gudang untuk data terbaru.',
      ],
      [
        'website'  => null,
        'uraian'   => 'Membuat laporan mingguan progress magang minggu ke-1.',
        'deadline' => now()->addDays(3)->toDateString(),
        'status'   => 'Selesai',
        'catatan'  => 'Sudah diserahkan ke mentor.',
      ],
      [
        'website'  => 'https://docs.google.com',
        'uraian'   => 'Dokumentasi alur proses bisnis departemen MIS.',
        'deadline' => now()->addDays(21)->toDateString(),
        'status'   => 'Tertunda',
        'catatan'  => 'Menunggu jadwal interview dengan staff terkait.',
      ],
    ];

    foreach ($cards->take(count($sampleTasks)) as $index => $card) {
      DB::table('intern_tasks')->insert([
        'board_id'   => $board->id,
        'list_id'    => $list->id,
        'card_id'    => $card->id,
        'website'    => $sampleTasks[$index]['website'],
        'uraian'     => $sampleTasks[$index]['uraian'],
        'deadline'   => $sampleTasks[$index]['deadline'],
        'status'     => $sampleTasks[$index]['status'],
        'catatan'    => $sampleTasks[$index]['catatan'],
        'created_at' => now(),
        'updated_at' => now(),
      ]);
    }

    $inserted = min($cards->count(), count($sampleTasks));
    $this->command->info("Berhasil insert {$inserted} data intern_tasks.");
  }
}
