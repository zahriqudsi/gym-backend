<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\User;
use App\Models\Trainee;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class TraineeController extends Controller
{

    public function index()
    {
        return Trainee::with('user','trainer')->get();
    }

    public function store(Request $request)
    {

        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'role'=>'trainee'
        ]);

        $trainee = Trainee::create([
            'user_id'=>$user->id,
            'trainer_id'=>$request->trainer_id,
            'start_date'=>now(),
            'fitness_goal'=>$request->fitness_goal
        ]);

        return $trainee;
    }

    public function show($id)
    {
        return Trainee::with('trainer','user')->findOrFail($id);
    }

    public function update(Request $request,$id)
    {

        $trainee = Trainee::findOrFail($id);

        $trainee->update($request->all());

        return $trainee;
    }

    public function destroy($id)
    {

        Trainee::destroy($id);

        return response()->json(['message'=>'Deleted']);

    }


    public function assignTrainer(Request $request,$id)
    {

        $trainee = Trainee::findOrFail($id);

        $trainee->trainer_id = $request->trainer_id;

        $trainee->save();

        return $trainee;

    }

}