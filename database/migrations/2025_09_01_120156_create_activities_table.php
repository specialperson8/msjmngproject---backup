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
    Schema::create('activities', function (Blueprint $table) {
      $table->id();
      $table->foreignId('card_id')->constrained('cards')->cascadeOnDelete();
      $table->foreignId('user_id')->nullable()->constrained('users', 'id')->cascadeOnDelete();
      $table->string('action', 150);
      $table->enum('isactive', [0, 1])->default(1); //1=active,0=not active
      $table->timestamp('created_at')->useCurrent();
      $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
      $table->string('user_create')->nullable();
      $table->string('user_update')->nullable();
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('activities');
  }
};
