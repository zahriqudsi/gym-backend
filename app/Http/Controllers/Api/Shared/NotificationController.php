<?php

namespace App\Http\Controllers\Api\Shared;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class NotificationController extends Controller
{

    public function index(Request $request)
    {
        return response()->json([
            'status' => 'success',
            'data' => $request->user()->notifications()->paginate(20)
        ]);
    }

    public function read(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();

        return response()->json([
            'status' => 'success',
            'message' => 'Notifications marked read'
        ]);
    }

}