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
        // Change emoji column collation to utf8mb4_bin for exact emoji comparison
        DB::statement('ALTER TABLE comment_reactions MODIFY emoji VARCHAR(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to default collation
        DB::statement('ALTER TABLE comment_reactions MODIFY emoji VARCHAR(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
    }
};
