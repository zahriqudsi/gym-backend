<?php

namespace App\Http\Controllers\Api\Shared;

use App\Models\ClassSchedule;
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

}