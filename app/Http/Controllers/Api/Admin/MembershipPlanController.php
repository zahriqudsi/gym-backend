<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\MembershipPlan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MembershipPlanController extends Controller
{

    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data' => MembershipPlan::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration_days' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'is_active' => 'boolean'
        ]);

        $plan = MembershipPlan::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Membership plan created successfully',
            'data' => $plan
        ], 201);
    }

    public function show($id)
    {
        $plan = MembershipPlan::findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => $plan
        ]);
    }

    public function update(Request $request, $id)
    {
        $plan = MembershipPlan::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'duration_days' => 'sometimes|integer|min:1',
            'price' => 'sometimes|numeric|min:0',
            'is_active' => 'boolean'
        ]);

        $plan->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Membership plan updated successfully',
            'data' => $plan
        ]);
    }

    public function destroy($id)
    {
        MembershipPlan::destroy($id);

        return response()->json([
            'status' => 'success',
            'message' => 'Membership plan deleted'
        ]);
    }

}