<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class GymClass extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'duration_minutes',
        'difficulty_level',
        'image',
        'is_active'
    ];

    public function schedules()
    {
        return $this->hasMany(ClassSchedule::class);
    }
}
