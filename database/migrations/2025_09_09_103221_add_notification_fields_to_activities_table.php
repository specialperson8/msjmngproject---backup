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
        Schema::table('activities', function (Blueprint $table) {
            // First, drop the foreign key constraint and make card_id nullable
            $table->dropForeign(['card_id']);
            $table->unsignedBigInteger('card_id')->nullable()->change();
            
            $table->unsignedBigInteger('board_id')->nullable()->after('card_id');
            $table->text('description')->nullable()->after('action');
            $table->json('data')->nullable()->after('description');
            $table->boolean('is_read')->default(false)->after('data');
            $table->timestamp('read_at')->nullable()->after('is_read');
            
            // Add foreign key constraints
            $table->foreign('card_id')->references('id')->on('cards')->onDelete('cascade');
            $table->foreign('board_id')->references('id')->on('boards')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('activities', function (Blueprint $table) {
            $table->dropForeign(['card_id']);
            $table->dropForeign(['board_id']);
            
            // Restore card_id to not nullable
            $table->unsignedBigInteger('card_id')->nullable(false)->change();
            $table->foreign('card_id')->references('id')->on('cards')->onDelete('cascade');
            
            $table->dropColumn(['board_id', 'description', 'data', 'is_read', 'read_at']);
        });
    }
};
