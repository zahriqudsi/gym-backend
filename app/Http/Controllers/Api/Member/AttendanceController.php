<?php

namespace App\Http\Controllers\Api\Member;

use App\Models\Attendance;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AttendanceController extends Controller
{

    public function index(Request $request)
    {

        $member = $request->user()->member;

        if (!$member) {
            return response()->json([
                'status' => 'error',
                'message' => 'Member profile not found.'
            ], 404);
        }

        $attendances = Attendance::where('member_id', $member->id)->get();

        return response()->json([
            'status' => 'success',
            'data' => $attendances
        ]);

    }

    public function checkin(Request $request)
    {
        $request->validate([
            'booking_id' => 'nullable|exists:bookings,id'
        ]);

        $attendance = Attendance::create([
            'member_id' => $request->user()->member->id,
            'booking_id' => $request->booking_id,
            'check_in_at' => now()
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Checked in successfully',
            'data' => $attendance
        ], 201);

    }

}