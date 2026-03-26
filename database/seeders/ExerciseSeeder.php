<?php

namespace Database\Seeders;

use App\Models\Exercise;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Throwable;

class ExerciseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            DB::transaction(function (): void {
                $catalog = [
                    ['name' => 'Flexiones', 'muscle_group' => 'pecho', 'equipment_required' => 'peso_corporal'],
                    ['name' => 'Flexiones declinadas', 'muscle_group' => 'pecho', 'equipment_required' => 'peso_corporal'],
                    ['name' => 'Fondos en paralelas', 'muscle_group' => 'triceps', 'equipment_required' => 'paralelas'],
                    ['name' => 'Press militar con banda', 'muscle_group' => 'hombro', 'equipment_required' => 'bandas'],
                    ['name' => 'Dominadas pronas', 'muscle_group' => 'espalda', 'equipment_required' => 'barra'],
                    ['name' => 'Dominadas supinas', 'muscle_group' => 'biceps', 'equipment_required' => 'barra'],
                    ['name' => 'Remo australiano', 'muscle_group' => 'espalda', 'equipment_required' => 'barra'],
                    ['name' => 'Curl bíceps con banda', 'muscle_group' => 'biceps', 'equipment_required' => 'bandas'],
                    ['name' => 'Sentadillas', 'muscle_group' => 'pierna', 'equipment_required' => 'peso_corporal'],
                    ['name' => 'Zancadas', 'muscle_group' => 'pierna', 'equipment_required' => 'peso_corporal'],
                    ['name' => 'Hip thrust', 'muscle_group' => 'pierna', 'equipment_required' => 'peso_corporal'],
                    ['name' => 'Elevaciones de piernas', 'muscle_group' => 'core', 'equipment_required' => 'barra'],
                    ['name' => 'Plancha', 'muscle_group' => 'core', 'equipment_required' => 'peso_corporal'],
                ];

                foreach ($catalog as $item) {
                    Exercise::query()->firstOrCreate(
                        ['user_id' => null, 'name' => $item['name']],
                        [
                            'description' => null,
                            'muscle_group' => $item['muscle_group'],
                            'equipment_required' => $item['equipment_required'],
                            'is_active' => true,
                        ]
                    );
                }

                User::query()->each(function (User $user): void {
                    Exercise::factory()
                        ->count(2)
                        ->forUser($user)
                        ->create([
                            'is_active' => true,
                        ]);
                });
            });
        } catch (Throwable $e) {
            report($e);
            throw $e;
        }
    }
}

