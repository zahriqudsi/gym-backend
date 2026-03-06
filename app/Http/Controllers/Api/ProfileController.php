<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProfileController extends Controller
{

    public function show(Request $request)
    {

        return response()->json([
            'status'=>'success',
            'data'=>$request->user()
        ]);
    }


    public function update(Request $request)
    {

        $user = $request->user();

        $user->update($request->only([
            'name',
            'phone'
        ]));

        return response()->json([
            'status'=>'success',
            'data'=>$user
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
            'avatar'=>'required|image'
        ]);

        $path = $request->file('avatar')->store('avatars','public');

        $user = $request->user();

        $user->avatar = $path;

        $user->save();

        return response()->json([
            'status'=>'success',
            'avatar'=>$path
        ]);
    }

}