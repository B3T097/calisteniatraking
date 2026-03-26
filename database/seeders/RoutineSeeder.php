<?php

namespace Database\Seeders;

use App\Models\Exercise;
use App\Models\Routine;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Throwable;

class RoutineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            DB::transaction(function (): void {
                $globalExercises = Exercise::query()->whereNull('user_id')->get()->keyBy('name');

                $templates = [
                    [
                        'name' => 'Torso Empuje',
                        'day_of_week' => 1,
                        'exercises' => [
                            ['name' => 'Flexiones', 'target_sets' => 4, 'min' => 8, 'max' => 15, 'rest' => 90],
                            ['name' => 'Fondos en paralelas', 'target_sets' => 4, 'min' => 6, 'max' => 12, 'rest' => 120],
                            ['name' => 'Press militar con banda', 'target_sets' => 3, 'min' => 10, 'max' => 15, 'rest' => 90],
                            ['name' => 'Plancha', 'target_sets' => 3, 'min' => null, 'max' => null, 'rest' => 60],
                        ],
                    ],
                    [
                        'name' => 'Torso Tirón',
                        'day_of_week' => 3,
                        'exercises' => [
                            ['name' => 'Dominadas pronas', 'target_sets' => 5, 'min' => 4, 'max' => 8, 'rest' => 150],
                            ['name' => 'Remo australiano', 'target_sets' => 4, 'min' => 8, 'max' => 15, 'rest' => 90],
                            ['name' => 'Curl bíceps con banda', 'target_sets' => 3, 'min' => 10, 'max' => 15, 'rest' => 75],
                            ['name' => 'Elevaciones de piernas', 'target_sets' => 3, 'min' => 8, 'max' => 15, 'rest' => 75],
                        ],
                    ],
                    [
                        'name' => 'Pierna + Core',
                        'day_of_week' => 5,
                        'exercises' => [
                            ['name' => 'Sentadillas', 'target_sets' => 5, 'min' => 10, 'max' => 20, 'rest' => 90],
                            ['name' => 'Zancadas', 'target_sets' => 4, 'min' => 8, 'max' => 16, 'rest' => 90],
                            ['name' => 'Hip thrust', 'target_sets' => 4, 'min' => 10, 'max' => 20, 'rest' => 90],
                            ['name' => 'Plancha', 'target_sets' => 3, 'min' => null, 'max' => null, 'rest' => 60],
                        ],
                    ],
                ];

                User::query()->each(function (User $user) use ($templates, $globalExercises): void {
                    foreach ($templates as $template) {
                        $routine = Routine::query()->create([
                            'user_id' => $user->id,
                            'name' => $template['name'],
                            'description' => null,
                            'day_of_week' => $template['day_of_week'],
                            'is_active' => true,
                        ]);

                        $exerciseOrder = 1;
                        foreach ($template['exercises'] as $target) {
                            $exercise = $globalExercises->get($target['name']);
                            if (! $exercise) {
                                continue;
                            }

                            $routine->exercises()->attach($exercise->id, [
                                'target_sets' => $target['target_sets'],
                                'target_reps_min' => $target['min'],
                                'target_reps_max' => $target['max'],
                                'rest_seconds' => $target['rest'],
                                'exercise_order' => $exerciseOrder++,
                                'notes' => null,
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }
                });
            });
        } catch (Throwable $e) {
            report($e);
            throw $e;
        }
    }
}

