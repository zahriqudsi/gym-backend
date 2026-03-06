<?php

namespace App\Http\Controllers\Api;

use App\Models\Payment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PaymentController extends Controller
{

    public function initiate(Request $request)
    {

        $payment = Payment::create([
            'user_id'=>$request->user()->id,
            'amount'=>$request->amount,
            'payment_method'=>'stripe',
            'status'=>'pending'
        ]);

        return $payment;

    }

    public function history(Request $request)
    {

        return Payment::where('user_id',$request->user()->id)->get();

    }

}