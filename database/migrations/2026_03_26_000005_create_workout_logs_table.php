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
        Schema::create('workout_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workout_session_id')->constrained()->cascadeOnDelete();
            $table->foreignId('exercise_id')->constrained()->restrictOnDelete();
            $table->unsignedTinyInteger('set_number');
            $table->unsignedSmallInteger('reps_achieved');
            $table->string('band_resistance')->nullable();
            $table->decimal('extra_weight_kg', 6, 2)->nullable();
            $table->unsignedTinyInteger('rpe')->nullable();
            $table->string('technique_notes')->nullable();
            $table->timestamp('performed_at')->nullable();
            $table->timestamps();

            $table->unique(['workout_session_id', 'exercise_id', 'set_number']);
            $table->index(['exercise_id', 'created_at']);
            $table->index(['workout_session_id', 'exercise_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workout_logs');
    }
};

