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

        if (!$member) {
            return response()->json([
                'status' => 'error',
                'message' => 'Member profile not found.'
            ], 404);
        }

        $membership = UserMembership::where('member_id', $member->id)
            ->where('status', 'active')
            ->first();

        return response()->json([
            'status' => 'success',
            'data' => $membership
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Renew Membership
    |--------------------------------------------------------------------------
    */

    public function renew(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|exists:membership_plans,id'
        ]);

        $member = $request->user()->member;

        if (!$member) {
            return response()->json([
                'status' => 'error',
                'message' => 'Member profile not found. If you registered recently, please contact support.'
            ], 404);
        }

        $plan = \App\Models\MembershipPlan::findOrFail($request->plan_id);

        $membership = UserMembership::create([
            'member_id' => $member->id,
            'plan_id' => $plan->id,
            'start_date' => now(),
            'end_date' => now()->addDays($plan->duration_days),
            'status' => 'active'
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Membership renewed successfully',
            'data' => $membership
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

        if (!$member) {
            return response()->json([
                'status' => 'error',
                'message' => 'Member profile not found.'
            ], 404);
        }

        $membership = UserMembership::where('member_id', $member->id)
            ->where('status', 'active')
            ->first();

        if (!$membership) {
            return response()->json([
                'status' => 'error',
                'message' => 'No active membership'
            ], 400);
        }

        $membership->update([
            'status' => 'frozen',
            'frozen_at' => now()
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Membership frozen successfully',
            'data' => $membership
        ]);
    }

}