<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\ClassSchedule;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ScheduleController extends Controller
{

    public function index()
    {
        $schedules = ClassSchedule::with(['gymClass', 'trainer.user'])->get();
        return response()->json([
            'status' => 'success',
            'data' => $schedules
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'gym_class_id' => 'required|exists:gym_classes,id',
            'trainer_id' => 'required|exists:trainers,id',
            'scheduled_at' => 'required|date|after:now',
            'capacity' => 'required|integer|min:1',
            'room' => 'nullable|string'
        ]);

        $schedule = ClassSchedule::create($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Schedule created successfully',
            'data' => $schedule
        ], 201);
    }

    public function show($id)
    {
        $schedule = ClassSchedule::with(['gymClass', 'trainer.user'])->findOrFail($id);
        return response()->json([
            'status' => 'success',
            'data' => $schedule
        ]);
    }

    public function update(Request $request, $id)
    {
        $schedule = ClassSchedule::findOrFail($id);

        $request->validate([
            'gym_class_id' => 'sometimes|exists:gym_classes,id',
            'trainer_id' => 'sometimes|exists:trainers,id',
            'scheduled_at' => 'sometimes|date',
            'capacity' => 'sometimes|integer|min:1',
            'room' => 'nullable|string',
            'status' => 'sometimes|in:scheduled,cancelled,completed'
        ]);

        $schedule->update($request->all());

        return response()->json([
            'status' => 'success',
            'message' => 'Schedule updated successfully',
            'data' => $schedule->fresh(['gymClass', 'trainer.user'])
        ]);
    }

    public function destroy($id)
    {
        ClassSchedule::destroy($id);

        return response()->json([
            'status' => 'success',
            'message' => 'Schedule deleted'
        ]);
    }

}