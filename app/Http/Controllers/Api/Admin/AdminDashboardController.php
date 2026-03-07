<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\User;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\MembershipPlan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminDashboardController extends Controller
{

    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data' => [
                'active_members' => User::where('role', 'member')->where('status', 'active')->count(),
                'total_trainers' => User::where('role', 'trainer')->count(),
                'total_trainees' => User::where('role', 'trainee')->count(),
                'total_revenue' => Payment::where('status', 'succeeded')->sum('amount'),
                'pending_payments' => Payment::where('status', 'pending')->count(),
                'total_bookings' => Booking::count(),
                'active_plans' => MembershipPlan::where('is_active', true)->count()
            ]
        ]);
    }

}