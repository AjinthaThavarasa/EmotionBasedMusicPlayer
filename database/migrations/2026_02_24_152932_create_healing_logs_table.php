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
        Schema::create('healing_logs', function (Blueprint $table) {
           $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->string('initial_emotion');
    $table->string('final_emotion')->nullable();
    $table->boolean('satisfied')->default(false);
    $table->boolean('improved')->default(false);
    $table->integer('attempt_number')->default(1);
    $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('healing_logs');
    }
};
