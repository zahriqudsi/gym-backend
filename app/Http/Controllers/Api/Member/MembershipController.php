<?php

namespace App\Http\Controllers\Api\Member;

use Illuminate\Http\Request;
use App\Models\UserMembership;
use App\Http\Controllers\Controller;

class MembershipController extends Controller
{

    public function show(Request $request)
    {

        $member = $request->user()->member;

        return UserMembership::where('member_id',$member->id)
            ->where('status','active')
            ->first();
    }


    /*
    |--------------------------------------------------------------------------
    | Renew Membership
    |--------------------------------------------------------------------------
    */

    public function renew(Request $request)
    {

        $member = $request->user()->member;

        $membership = UserMembership::create([
            'member_id'=>$member->id,
            'plan_id'=>$request->plan_id,
            'start_date'=>now(),
            'end_date'=>now()->addDays(30),
            'status'=>'active'
        ]);

        return response()->json([
            'status'=>'success',
            'data'=>$membership
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Freeze Membership
    |--------------------------------------------------------------------------
    */

    public function freeze(Request $request)
    {

        $member = $request->user()->member;

        $membership = UserMembership::where('member_id',$member->id)
            ->where('status','active')
            ->first();

        if(!$membership)
        {
            return response()->json([
                'message'=>'No active membership'
            ],400);
        }

        $membership->status = 'frozen';

        $membership->save();

        return response()->json([
            'status'=>'success',
            'data'=>$membership
        ]);
    }

}