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
        Schema::create('routine_exercise', function (Blueprint $table) {
            $table->id();
            $table->foreignId('routine_id')->constrained()->cascadeOnDelete();
            $table->foreignId('exercise_id')->constrained()->restrictOnDelete();
            $table->unsignedTinyInteger('target_sets');
            $table->unsignedTinyInteger('target_reps_min')->nullable();
            $table->unsignedTinyInteger('target_reps_max')->nullable();
            $table->unsignedSmallInteger('rest_seconds')->nullable();
            $table->unsignedSmallInteger('exercise_order');
            $table->string('notes')->nullable();
            $table->timestamps();

            $table->unique(['routine_id', 'exercise_order']);
            $table->index(['routine_id', 'exercise_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('routine_exercise');
    }
};

