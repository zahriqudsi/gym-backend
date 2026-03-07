<?php

namespace App\Http\Controllers\Api\Trainee;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Trainee;

class MessageController extends Controller
{

    public function index(Request $request)
    {
        $user = $request->user();
        $messages = Message::where('sender_id', $user->id)
            ->orWhere('receiver_id', $user->id)
            ->with(['sender', 'receiver'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json([
            'status' => 'success',
            'data' => $messages
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'body' => 'required|string',
            'receiver_id' => 'required|exists:users,id'
        ]);

        $message = Message::create([
            'sender_id' => $request->user()->id,
            'receiver_id' => $request->receiver_id,
            'body' => $request->body
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Message sent',
            'data' => $message
        ], 201);
    }

}