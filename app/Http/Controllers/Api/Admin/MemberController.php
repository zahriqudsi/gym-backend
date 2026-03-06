<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\User;
use App\Models\Member;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller
{

    public function index()
    {
        $members = Member::with('user')->paginate(10);

        return response()->json([
            'status'=>'success',
            'data'=>$members
        ]);
    }


    public function store(Request $request)
    {

        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'role'=>'member'
        ]);

        $member = Member::create([
            'user_id'=>$user->id,
            'joined_date'=>now()
        ]);

        return response()->json([
            'status'=>'success',
            'data'=>$member
        ]);
    }


    public function show($id)
    {

        $member = Member::with('user')->findOrFail($id);

        return response()->json([
            'status'=>'success',
            'data'=>$member
        ]);

    }


    public function update(Request $request,$id)
    {

        $member = Member::findOrFail($id);

        $member->update($request->all());

        return response()->json([
            'status'=>'success',
            'data'=>$member
        ]);

    }


    public function destroy($id)
    {

        Member::destroy($id);

        return response()->json([
            'status'=>'success',
            'message'=>'Member deleted'
        ]);

    }

}