<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ClassSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'gym_class_id',
        'trainer_id',
        'scheduled_at',
        'capacity',
        'booked_count',
        'room',
        'status'
    ];

    public function gymClass()
    {
        return $this->belongsTo(GymClass::class);
    }

    public function trainer()
    {
        return $this->belongsTo(Trainer::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'schedule_id');
    }
}
