<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\User;
use App\Models\Trainer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class TrainerController extends Controller
{

    public function index()
    {
        return response()->json([
            'status' => 'success',
            'data' => Trainer::with('user')->get()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'phone' => 'nullable|string|max:20',
            'specialization' => 'nullable|string',
            'bio' => 'nullable|string',
            'certifications' => 'nullable|array'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'role' => 'trainer'
        ]);

        $trainer = Trainer::create([
            'user_id' => $user->id,
            'hire_date' => now(),
            'specialization' => $request->specialization,
            'bio' => $request->bio,
            'certifications' => $request->certifications
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Trainer created successfully',
            'data' => $trainer->load('user')
        ], 201);
    }

    public function show($id)
    {
        $trainer = Trainer::with('user')->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => $trainer
        ]);
    }

    public function update(Request $request, $id)
    {
        $trainer = Trainer::with('user')->findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $trainer->user_id,
            'phone' => 'nullable|string|max:20',
            'specialization' => 'nullable|string',
            'bio' => 'nullable|string',
            'certifications' => 'nullable|array',
            'status' => 'sometimes|in:active,suspended,frozen'
        ]);

        $userData = $request->only(['name', 'email', 'phone', 'status']);
        if (!empty($userData)) {
            $trainer->user->update($userData);
        }

        $trainer->update($request->only([
            'specialization',
            'bio',
            'certifications'
        ]));

        return response()->json([
            'status' => 'success',
            'message' => 'Trainer updated successfully',
            'data' => $trainer->fresh('user')
        ]);
    }

    public function destroy($id)
    {
        Trainer::destroy($id);

        return response()->json([
            'status' => 'success',
            'message' => 'Trainer deleted'
        ]);
    }

}