<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class NotificationController extends Controller
{

    public function index()
    {

        return [
            'notifications'=>[]
        ];

    }

    public function read(Request $request)
    {

        return [
            'message'=>'Notifications marked read'
        ];

    }

}