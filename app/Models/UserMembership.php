<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserMembership extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'plan_id',
        'payment_id',
        'start_date',
        'end_date',
        'status',
        'frozen_at',
        'frozen_days'
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function plan()
    {
        return $this->belongsTo(MembershipPlan::class);
    }
}
