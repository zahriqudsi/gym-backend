<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class WorkoutProgram extends Model
{
    use HasFactory;

    protected $fillable = [
        'trainer_id',
        'trainee_id',
        'name',
        'description',
        'weeks_duration',
        'start_date',
        'is_active'
    ];

    public function trainer()
    {
        return $this->belongsTo(Trainer::class);
    }

    public function trainee()
    {
        return $this->belongsTo(Trainee::class);
    }
}
