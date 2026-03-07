<?php

namespace App\Http\Controllers\Api\Shared;

use App\Models\Payment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PaymentController extends Controller
{

    public function initiate(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'currency' => 'sometimes|string|size:3',
            'description' => 'nullable|string'
        ]);

        $payment = Payment::create([
            'user_id' => $request->user()->id,
            'amount' => $request->amount,
            'currency' => $request->currency ?? 'USD',
            'payment_method' => 'stripe', // Default for initiation
            'status' => 'pending',
            'description' => $request->description
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Payment initiated successfully',
            'data' => $payment
        ], 201);

    }

    public function history(Request $request)
    {
        $payments = Payment::where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $payments
        ]);

    }

}