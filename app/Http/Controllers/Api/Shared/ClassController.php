<?php

namespace App\Http\Controllers\Api\Shared;

use App\Models\GymClass;
use App\Http\Controllers\Controller;

class ClassController extends Controller
{

    public function index()
    {
        $classes = GymClass::where('is_active', true)->get();

        return response()->json([
            'status' => 'success',
            'data' => $classes
        ]);
    }

}