<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("UPDATE cards SET card_color = 'task-card-white' WHERE card_color IS NULL OR card_color = ''");
        DB::statement("ALTER TABLE cards MODIFY card_color VARCHAR(32) NOT NULL DEFAULT 'task-card-white'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE cards MODIFY card_color VARCHAR(32) NULL DEFAULT NULL");
    }
};
