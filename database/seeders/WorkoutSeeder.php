<?php

namespace Database\Seeders;

use App\Models\Exercise;
use App\Models\Routine;
use App\Models\User;
use App\Models\WorkoutLog;
use App\Models\WorkoutSession;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Throwable;

class WorkoutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            DB::transaction(function (): void {
                User::query()->each(function (User $user): void {
                    $routines = Routine::query()
                        ->where('user_id', $user->id)
                        ->with('exercises')
                        ->get();

                    $globalExercises = Exercise::query()->whereNull('user_id')->get();

                    $sessionsCount = 10;
                    for ($i = 0; $i < $sessionsCount; $i++) {
                        $day = CarbonImmutable::now()->subDays(fake()->numberBetween(0, 27));
                        $startedAt = $day->setTime(fake()->numberBetween(6, 21), fake()->randomElement([0, 15, 30, 45]));
                        $finishedAt = $startedAt->addMinutes(fake()->numberBetween(35, 95));

                        $useRoutine = $routines->isNotEmpty() && fake()->boolean(80);
                        $routine = $useRoutine ? $routines->random() : null;

                        $session = WorkoutSession::query()->create([
                            'user_id' => $user->id,
                            'routine_id' => $routine?->id,
                            'started_at' => $startedAt,
                            'finished_at' => $finishedAt,
                            'general_notes' => fake()->optional(0.2)->sentence(),
                            'source' => $routine ? 'routine' : 'free',
                        ]);

                        if ($routine) {
                            $this->seedFromRoutine($session, $routine);
                        } else {
                            $this->seedFreeSession($session, $globalExercises);
                        }
                    }
                });
            });
        } catch (Throwable $e) {
            report($e);
            throw $e;
        }
    }

    private function seedFromRoutine(WorkoutSession $session, Routine $routine): void
    {
        foreach ($routine->exercises as $exercise) {
            $targetSets = (int) $exercise->pivot->target_sets;
            $min = $exercise->pivot->target_reps_min;
            $max = $exercise->pivot->target_reps_max;

            for ($setNumber = 1; $setNumber <= $targetSets; $setNumber++) {
                $reps = $this->pickReps($min, $max);

                WorkoutLog::query()->create([
                    'workout_session_id' => $session->id,
                    'exercise_id' => $exercise->id,
                    'set_number' => $setNumber,
                    'reps_achieved' => $reps,
                    'band_resistance' => $this->pickBand($exercise->equipment_required),
                    'extra_weight_kg' => $this->pickExtraWeight($exercise->equipment_required, $reps),
                    'rpe' => fake()->numberBetween(6, 10),
                    'technique_notes' => fake()->optional(0.15)->sentence(),
                    'performed_at' => null,
                ]);
            }
        }
    }

    private function seedFreeSession(WorkoutSession $session, $exercisePool): void
    {
        $picked = $exercisePool->shuffle()->take(fake()->numberBetween(3, 6));

        foreach ($picked as $exercise) {
            $sets = fake()->numberBetween(2, 5);

            for ($setNumber = 1; $setNumber <= $sets; $setNumber++) {
                WorkoutLog::query()->create([
                    'workout_session_id' => $session->id,
                    'exercise_id' => $exercise->id,
                    'set_number' => $setNumber,
                    'reps_achieved' => fake()->numberBetween(5, 15),
                    'band_resistance' => $this->pickBand($exercise->equipment_required),
                    'extra_weight_kg' => $this->pickExtraWeight($exercise->equipment_required, null),
                    'rpe' => fake()->optional(0.8)->numberBetween(6, 10),
                    'technique_notes' => fake()->optional(0.2)->sentence(),
                    'performed_at' => null,
                ]);
            }
        }
    }

    private function pickReps(?int $min, ?int $max): int
    {
        if (is_int($min) && is_int($max) && $min > 0 && $max >= $min) {
            return fake()->numberBetween($min, $max);
        }

        return fake()->numberBetween(6, 15);
    }

    private function pickBand(string $equipmentRequired): ?string
    {
        if ($equipmentRequired !== 'bandas') {
            return null;
        }

        return fake()->randomElement(['roja', 'negra', 'morada']);
    }

    private function pickExtraWeight(string $equipmentRequired, ?int $reps): ?float
    {
        if ($equipmentRequired !== 'lastre') {
            return null;
        }

        $max = $reps !== null && $reps <= 6 ? 25 : 15;

        return fake()->randomFloat(2, 2, $max);
    }
}

