<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        User::factory()->count(2)->create();

        $this->call([
            ExerciseSeeder::class,
            RoutineSeeder::class,
            WorkoutSeeder::class,
        ]);
    }
}
