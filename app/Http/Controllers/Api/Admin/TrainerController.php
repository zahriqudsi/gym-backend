<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\User;
use App\Models\Trainer;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class TrainerController extends Controller
{

    public function index()
    {
        return Trainer::with('user')->get();
    }

    public function store(Request $request)
    {

        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'role'=>'trainer'
        ]);

        $trainer = Trainer::create([
            'user_id'=>$user->id,
            'hire_date'=>now(),
            'specialization'=>$request->specialization
        ]);

        return response()->json([
            'status'=>'success',
            'data'=>$trainer
        ]);
    }

    public function show($id)
    {
        return Trainer::with('user')->findOrFail($id);
    }

    public function update(Request $request,$id)
    {

        $trainer = Trainer::findOrFail($id);

        $trainer->update($request->all());

        return $trainer;
    }

    public function destroy($id)
    {
        Trainer::destroy($id);

        return response()->json(['message'=>'Trainer deleted']);
    }

}