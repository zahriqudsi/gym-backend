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

        return Attendance::where('member_id',$member->id)->get();

    }

    public function checkin(Request $request)
    {

        $attendance = Attendance::create([
            'member_id'=>$request->user()->member->id,
            'check_in_at'=>now()
        ]);

        return $attendance;

    }

}