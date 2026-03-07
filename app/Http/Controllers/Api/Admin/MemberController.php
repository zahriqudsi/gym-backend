<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\User;
use App\Models\Member;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller
{

    public function index()
    {
        $members = Member::with('user')->paginate(10);

        return response()->json([
            'status' => 'success',
            'data' => $members
        ]);
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string',
            'emergency_contact' => 'nullable|string',
            'emergency_phone' => 'nullable|string',
            'medical_notes' => 'nullable|string'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'role' => 'member'
        ]);

        $member = Member::create([
            'user_id' => $user->id,
            'date_of_birth' => $request->date_of_birth,
            'gender' => $request->gender,
            'address' => $request->address,
            'emergency_contact' => $request->emergency_contact,
            'emergency_phone' => $request->emergency_phone,
            'medical_notes' => $request->medical_notes,
            'joined_date' => now()
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Member created successfully',
            'data' => $member->load('user')
        ], 201);
    }


    public function show($id)
    {

        $member = Member::with('user')->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => $member
        ]);

    }


    public function update(Request $request, $id)
    {
        $member = Member::with('user')->findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $member->user_id,
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|in:male,female,other',
            'address' => 'nullable|string',
            'emergency_contact' => 'nullable|string',
            'emergency_phone' => 'nullable|string',
            'medical_notes' => 'nullable|string',
            'status' => 'sometimes|in:active,suspended,frozen'
        ]);

        $userData = $request->only(['name', 'email', 'phone', 'status']);
        if (!empty($userData)) {
            $member->user->update($userData);
        }

        $member->update($request->only([
            'date_of_birth',
            'gender',
            'address',
            'emergency_contact',
            'emergency_phone',
            'medical_notes'
        ]));

        return response()->json([
            'status' => 'success',
            'message' => 'Member updated successfully',
            'data' => $member->fresh('user')
        ]);

    }


    public function destroy($id)
    {

        Member::destroy($id);

        return response()->json([
            'status' => 'success',
            'message' => 'Member deleted'
        ]);

    }

}