<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\MembershipPlan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MembershipPlanController extends Controller
{

    public function index()
    {
        return MembershipPlan::all();
    }

    public function store(Request $request)
    {

        $plan = MembershipPlan::create($request->all());

        return response()->json([
            'status' => 'success',
            'data' => $plan
        ], 201);
    }

    public function show($id)
    {
        return MembershipPlan::findOrFail($id);
    }

    public function update(Request $request, $id)
    {

        $plan = MembershipPlan::findOrFail($id);

        $plan->update($request->all());

        return $plan;
    }

    public function destroy($id)
    {
        MembershipPlan::destroy($id);

        return response()->json(['message' => 'Deleted']);
    }

}