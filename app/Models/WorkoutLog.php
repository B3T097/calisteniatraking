<?php

namespace App\Models;

use Database\Factories\WorkoutLogFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'workout_session_id',
    'exercise_id',
    'set_number',
    'reps_achieved',
    'band_resistance',
    'extra_weight_kg',
    'rpe',
    'technique_notes',
    'performed_at',
])]
class WorkoutLog extends Model
{
    /** @use HasFactory<WorkoutLogFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'extra_weight_kg' => 'decimal:2',
            'performed_at' => 'datetime',
        ];
    }

    public function workoutSession(): BelongsTo
    {
        return $this->belongsTo(WorkoutSession::class);
    }

    public function exercise(): BelongsTo
    {
        return $this->belongsTo(Exercise::class);
    }
}

