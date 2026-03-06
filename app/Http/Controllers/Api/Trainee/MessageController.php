<?php

namespace App\Http\Controllers\Api\Trainee;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class MessageController extends Controller
{

    public function index()
    {

        return response()->json([
            'messages'=>[]
        ]);

    }

    public function store(Request $request)
    {

        return response()->json([
            'message'=>'Message sent'
        ]);

    }

}