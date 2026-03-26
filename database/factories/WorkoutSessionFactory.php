<?php

namespace Database\Factories;

use App\Models\Routine;
use App\Models\User;
use App\Models\WorkoutSession;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<WorkoutSession>
 */
class WorkoutSessionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startedAt = fake()->dateTimeBetween('-30 days', 'now');
        $finishedAt = fake()->optional(0.9)->dateTimeBetween($startedAt, (clone $startedAt)->modify('+2 hours'));

        return [
            'user_id' => User::factory(),
            'routine_id' => null,
            'started_at' => $startedAt,
            'finished_at' => $finishedAt,
            'general_notes' => fake()->optional()->sentence(),
            'source' => fake()->randomElement(['routine', 'free']),
        ];
    }

    public function forRoutine(Routine $routine): static
    {
        return $this->state(fn () => [
            'user_id' => $routine->user_id,
            'routine_id' => $routine->id,
            'source' => 'routine',
        ]);
    }
}

