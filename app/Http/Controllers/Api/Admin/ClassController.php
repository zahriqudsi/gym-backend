<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\GymClass;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ClassController extends Controller
{

    public function index()
    {
        return GymClass::all();
    }

    public function store(Request $request)
    {
        return GymClass::create($request->all());
    }

    public function show($id)
    {
        return GymClass::findOrFail($id);
    }

    public function update(Request $request,$id)
    {
        $class = GymClass::findOrFail($id);

        $class->update($request->all());

        return $class;
    }

    public function destroy($id)
    {
        GymClass::destroy($id);

        return response()->json(['message'=>'Deleted']);
    }

}