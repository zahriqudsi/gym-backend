<?php

namespace App\Http\Controllers\Api\Trainee;

use App\Models\WorkoutProgram;
use App\Models\WorkoutLog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class WorkoutController extends Controller
{

    public function index(Request $request)
    {

        $trainee = $request->user()->trainee;

        if (!$trainee) {
            return response()->json([
                'status' => 'error',
                'message' => 'Trainee profile not found.'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => WorkoutProgram::where('trainee_id', $trainee->id)->get()
        ]);

    }

    public function show($id)
    {
        return response()->json([
            'status' => 'success',
            'data' => WorkoutProgram::findOrFail($id)
        ]);
    }

    public function log(Request $request)
    {
        $request->validate([
            'exercise_id' => 'required|exists:exercises,id',
            'program_id' => 'required|exists:workout_programs,id',
            'sets_completed' => 'nullable|integer',
            'reps_completed' => 'nullable|integer',
            'weight_used_kg' => 'nullable|numeric',
            'notes' => 'nullable|string'
        ]);

        $log = WorkoutLog::create([
            'trainee_id' => $request->user()->trainee->id,
            'exercise_id' => $request->exercise_id,
            'program_id' => $request->program_id,
            'logged_at' => now(),
            'sets_completed' => $request->sets_completed,
            'reps_completed' => $request->reps_completed,
            'weight_used_kg' => $request->weight_used_kg,
            'notes' => $request->notes
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Workout log created successfully',
            'data' => $log
        ], 201);

    }

}