<?php

namespace App\Http\Controllers\Api\Member;

use App\Models\Booking;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BookingController extends Controller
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

        $bookings = Booking::where('member_id', $member->id)->with('schedule.gymClass')->get();

        return response()->json([
            'status' => 'success',
            'data' => $bookings
        ]);

    }

    public function store(Request $request)
    {
        $request->validate([
            'schedule_id' => 'required|exists:class_schedules,id'
        ]);

        $member = $request->user()->member;

        if (!$member) {
            return response()->json([
                'status' => 'error',
                'message' => 'Member profile not found.'
            ], 404);
        }

        $booking = Booking::create([
            'member_id' => $member->id,
            'schedule_id' => $request->schedule_id,
            'qr_code' => Str::random(20),
            'booked_at' => now()
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Booking created successfully',
            'data' => $booking
        ], 201);

    }

    public function destroy($id)
    {

        Booking::destroy($id);

        return response()->json([
            'status' => 'success',
            'message' => 'Booking cancelled successfully'
        ]);

    }

}