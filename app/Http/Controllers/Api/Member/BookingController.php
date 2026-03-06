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

        return Booking::where('member_id',$member->id)->get();

    }

    public function store(Request $request)
    {

        $member = $request->user()->member;

        $booking = Booking::create([
            'member_id'=>$member->id,
            'schedule_id'=>$request->schedule_id,
            'qr_code'=>Str::random(20),
            'booked_at'=>now()
        ]);

        return $booking;

    }

    public function destroy($id)
    {

        Booking::destroy($id);

        return response()->json(['message'=>'Booking cancelled']);

    }

}