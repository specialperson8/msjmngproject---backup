<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('intern_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('board_id')->constrained('boards')->onDelete('cascade');
            $table->foreignId('list_id')->constrained('board_lists')->onDelete('cascade');
            $table->foreignId('card_id')->constrained('cards')->onDelete('cascade');
            $table->string('website')->nullable();
            $table->text('uraian')->nullable(); // Deskripsi tugas
            $table->date('deadline')->nullable();
            $table->enum('status', ['Belum Mulai', 'Sedang Dikerjakan', 'Selesai', 'Tertunda'])->default('Belum Mulai');
            $table->text('catatan')->nullable(); // Notes
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('intern_tasks');
    }
};
