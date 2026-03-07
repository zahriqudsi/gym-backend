<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Trainer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'specialization',
        'bio',
        'certifications',
        'hire_date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function trainees()
    {
        return $this->hasMany(Trainee::class);
    }

    public function schedules()
    {
        return $this->hasMany(ClassSchedule::class);
    }
}