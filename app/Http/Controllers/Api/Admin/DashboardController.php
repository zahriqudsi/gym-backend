<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\User;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\MembershipPlan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{

    public function index()
    {

        return response()->json([

            'active_members'=>User::where('role','member')->count(),

            'total_revenue'=>Payment::sum('amount'),

            'total_bookings'=>Booking::count(),

            'plans'=>MembershipPlan::count()

        ]);

    }

}