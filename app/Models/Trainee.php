<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Trainee extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'trainer_id',
        'date_of_birth',
        'weight_kg',
        'height_cm',
        'fitness_goal',
        'start_date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function trainer()
    {
        return $this->belongsTo(Trainer::class);
    }

    public function programs()
    {
        return $this->hasMany(WorkoutProgram::class);
    }
}