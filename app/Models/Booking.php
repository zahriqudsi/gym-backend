<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'schedule_id',
        'status',
        'booked_at',
        'cancelled_at',
        'qr_code'
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function schedule()
    {
        return $this->belongsTo(ClassSchedule::class);
    }
}