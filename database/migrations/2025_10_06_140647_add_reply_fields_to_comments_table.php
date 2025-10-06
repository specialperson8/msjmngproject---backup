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
        Schema::table('comments', function (Blueprint $table) {
            $table->unsignedBigInteger('reply_to_comment_id')->nullable()->after('content');
            $table->string('reply_to_author')->nullable()->after('reply_to_comment_id');
            
            // Add foreign key constraint
            $table->foreign('reply_to_comment_id')->references('id')->on('comments')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->dropForeign(['reply_to_comment_id']);
            $table->dropColumn(['reply_to_comment_id', 'reply_to_author']);
        });
    }
};
