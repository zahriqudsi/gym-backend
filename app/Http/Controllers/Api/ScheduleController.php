<?php

namespace App\Http\Controllers\Api;

use App\Models\ClassSchedule;
use App\Http\Controllers\Controller;

class ScheduleController extends Controller
{

    public function index()
    {

        return ClassSchedule::with('gymClass','trainer')->get();

    }

}