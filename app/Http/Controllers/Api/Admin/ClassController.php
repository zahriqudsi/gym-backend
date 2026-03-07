<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\GymClass;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ClassController extends Controller
{

    public function index()
    {
        $classes = GymClass::all();
        return response()->json([
            'status' => 'success',
            'data' => $classes
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration_minutes' => 'required|integer|min:1',
            'difficulty_level' => 'nullable|in:beginner,intermediate,advanced',
            'is_active' => 'boolean'
        ]);

        $class = GymClass::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Class created successfully',
            'data' => $class
        ], 201);
    }

    public function show($id)
    {
        $class = GymClass::findOrFail($id);
        return response()->json([
            'status' => 'success',
            'data' => $class
        ]);
    }

    public function update(Request $request, $id)
    {
        $class = GymClass::findOrFail($id);

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'duration_minutes' => 'sometimes|integer|min:1',
            'difficulty_level' => 'nullable|in:beginner,intermediate,advanced',
            'is_active' => 'boolean'
        ]);

        $class->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Class updated successfully',
            'data' => $class
        ]);
    }

    public function destroy($id)
    {
        GymClass::destroy($id);

        return response()->json([
            'status' => 'success',
            'message' => 'Class deleted'
        ]);
    }

}