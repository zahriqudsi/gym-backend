<?php

namespace App\Http\Controllers\Api;

use App\Models\GymClass;
use App\Http\Controllers\Controller;

class ClassController extends Controller
{

    public function index()
    {

        return GymClass::where('is_active',true)->get();

    }

}