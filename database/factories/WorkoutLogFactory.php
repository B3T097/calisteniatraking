<?php

namespace Database\Factories;

use App\Models\Exercise;
use App\Models\WorkoutLog;
use App\Models\WorkoutSession;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorkoutLog>
 */
class WorkoutLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $reps = fake()->numberBetween(1, 15);

        return [
            'workout_session_id' => WorkoutSession::factory(),
            'exercise_id' => Exercise::factory(),
            'set_number' => fake()->numberBetween(1, 5),
            'reps_achieved' => $reps,
            'band_resistance' => fake()->optional()->randomElement(['roja', 'negra', 'morada', 'ninguna']),
            'extra_weight_kg' => fake()->optional()->randomFloat(2, 0, 30),
            'rpe' => fake()->optional(0.8)->numberBetween(6, 10),
            'technique_notes' => fake()->optional()->sentence(),
            'performed_at' => fake()->optional()->dateTimeBetween('-30 days', 'now'),
        ];
    }

    public function forSession(WorkoutSession $session): static
    {
        return $this->state(fn () => ['workout_session_id' => $session->id]);
    }

    public function forExercise(Exercise $exercise): static
    {
        return $this->state(fn () => ['exercise_id' => $exercise->id]);
    }

    public function setNumber(int $setNumber): static
    {
        return $this->state(fn () => ['set_number' => $setNumber]);
    }
}

