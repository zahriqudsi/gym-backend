<?php

namespace App\Http\Controllers\Api\Trainee;

use App\Models\WorkoutLog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProgressController extends Controller
{

    public function index(Request $request)
    {

        $trainee = $request->user()->trainee;

        return WorkoutLog::where('trainee_id',$trainee->id)->get();

    }

}