<?php

namespace Database\Factories;

use App\Models\Exercise;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Exercise>
 */
class ExerciseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $muscleGroups = ['pecho', 'espalda', 'pierna', 'hombro', 'core', 'biceps', 'triceps'];
        $equipment = ['peso_corporal', 'bandas', 'lastre', 'mancuerna', 'barra', 'paralelas'];

        return [
            'user_id' => null,
            'name' => fake()->unique()->randomElement([
                'Flexiones',
                'Flexiones inclinadas',
                'Fondos en paralelas',
                'Dominadas pronas',
                'Dominadas supinas',
                'Remo australiano',
                'Sentadillas',
                'Zancadas',
                'Elevaciones de piernas',
                'Plancha',
            ]),
            'description' => fake()->optional()->paragraph(),
            'muscle_group' => fake()->randomElement($muscleGroups),
            'equipment_required' => fake()->randomElement($equipment),
            'is_active' => true,
        ];
    }

    public function forUser(User $user): static
    {
        return $this->state(fn () => ['user_id' => $user->id]);
    }
}

