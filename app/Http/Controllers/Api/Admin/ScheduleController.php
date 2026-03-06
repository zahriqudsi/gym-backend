<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\ClassSchedule;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ScheduleController extends Controller
{

    public function index()
    {
        return ClassSchedule::with('gymClass','trainer')->get();
    }

    public function store(Request $request)
    {

        $schedule = ClassSchedule::create($request->all());

        return response()->json([
            'status'=>'success',
            'data'=>$schedule
        ]);

    }

    public function show($id)
    {
        return ClassSchedule::findOrFail($id);
    }

    public function update(Request $request,$id)
    {

        $schedule = ClassSchedule::findOrFail($id);

        $schedule->update($request->all());

        return $schedule;
    }

    public function destroy($id)
    {
        ClassSchedule::destroy($id);

        return response()->json(['message'=>'Deleted']);
    }

}