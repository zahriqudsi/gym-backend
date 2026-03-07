<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WorkoutLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'trainee_id',
        'exercise_id',
        'program_id',
        'sets_completed',
        'reps_completed',
        'weight_used_kg',
        'logged_at',
        'notes'
    ];

    public function trainee()
    {
        return $this->belongsTo(Trainee::class);
    }

    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }

    public function program()
    {
        return $this->belongsTo(WorkoutProgram::class);
    }
}
