<?php

namespace Database\Factories;

use App\Models\Routine;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Routine>
 */
class RoutineFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'name' => fake()->randomElement([
                'Torso Empuje',
                'Torso Tirón',
                'Pierna + Core',
                'Full Body',
                'Upper Hypertrophy',
                'Lower Hypertrophy',
            ]).' - '.fake()->randomElement(['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado']),
            'description' => fake()->optional()->sentence(),
            'day_of_week' => fake()->optional()->numberBetween(1, 7),
            'is_active' => true,
        ];
    }
}

