<?php

namespace App\Http\Controllers\Api\Shared;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProfileController extends Controller
{

    public function show(Request $request)
    {

        return response()->json([
            'status' => 'success',
            'data' => $request->user()
        ]);
    }


    public function update(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name' => 'sometimes|string|max:255',
            'phone' => 'nullable|string|max:20',
            'fcm_token' => 'nullable|string'
        ]);

        $user->update($request->only([
            'name',
            'phone',
            'fcm_token'
        ]));

        return response()->json([
            'status' => 'success',
            'message' => 'Profile updated successfully',
            'data' => $user
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Upload Avatar
    |--------------------------------------------------------------------------
    */

    public function avatar(Request $request)
    {

        $request->validate([
            'avatar' => 'required|image'
        ]);

        $path = $request->file('avatar')->store('avatars', 'public');

        $user = $request->user();

        $user->avatar = $path;

        $user->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Avatar uploaded successfully',
            'data' => [
                'avatar' => $path
            ]
        ]);
    }

}