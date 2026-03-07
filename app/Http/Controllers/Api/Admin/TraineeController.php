<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\User;
use App\Models\Trainee;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class TraineeController extends Controller
{

    public function index()
    {
        return Trainee::with('user', 'trainer')->get();
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'phone' => 'nullable|string|max:20',
            'trainer_id' => 'required|exists:trainers,id',
            'date_of_birth' => 'nullable|date',
            'weight_kg' => 'nullable|numeric',
            'height_cm' => 'nullable|numeric',
            'fitness_goal' => 'nullable|string'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'role' => 'trainee'
        ]);

        $trainee = Trainee::create([
            'user_id' => $user->id,
            'trainer_id' => $request->trainer_id,
            'date_of_birth' => $request->date_of_birth,
            'weight_kg' => $request->weight_kg,
            'height_cm' => $request->height_cm,
            'start_date' => now(),
            'fitness_goal' => $request->fitness_goal
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $trainee->load('user', 'trainer.user')
        ], 201);
    }

    public function show($id)
    {
        return Trainee::with('trainer', 'user')->findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $trainee = Trainee::with('user')->findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:users,email,' . $trainee->user_id,
            'phone' => 'nullable|string|max:20',
            'trainer_id' => 'sometimes|exists:trainers,id',
            'date_of_birth' => 'nullable|date',
            'weight_kg' => 'nullable|numeric',
            'height_cm' => 'nullable|numeric',
            'fitness_goal' => 'nullable|string',
            'status' => 'sometimes|in:active,suspended,frozen'
        ]);

        $userData = $request->only(['name', 'email', 'phone', 'status']);
        if (!empty($userData)) {
            $trainee->user->update($userData);
        }

        $trainee->update($request->only([
            'trainer_id',
            'date_of_birth',
            'weight_kg',
            'height_cm',
            'fitness_goal'
        ]));

        return response()->json([
            'status' => 'success',
            'data' => $trainee->fresh('user', 'trainer.user')
        ]);
    }

    public function destroy($id)
    {
        Trainee::destroy($id);

        return response()->json([
            'status' => 'success',
            'message' => 'Trainee deleted'
        ]);
    }

    public function assign(Request $request, $id)
    {
        $trainee = Trainee::findOrFail($id);

        $request->validate([
            'trainer_id' => 'required|exists:trainers,id'
        ]);

        $trainee->update([
            'trainer_id' => $request->trainer_id
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $trainee->load('trainer.user')
        ]);
    }

}