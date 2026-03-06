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

        return WorkoutProgram::where('trainee_id',$trainee->id)->get();

    }

    public function show($id)
    {
        return WorkoutProgram::findOrFail($id);
    }

    public function log(Request $request)
    {

        return WorkoutLog::create($request->all());

    }

}