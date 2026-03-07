<?php

namespace App\Http\Controllers\Api\Admin;

use App\Models\Payment;
use App\Models\Attendance;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ReportController extends Controller
{

    public function revenue(Request $request)
    {
        $request->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date'
        ]);

        $from = $request->from ?? now()->startOfMonth();
        $to = $request->to ?? now();

        $revenue = Payment::where('status', 'succeeded')
            ->whereBetween('created_at', [$from, $to])
            ->sum('amount');

        return response()->json([
            'status' => 'success',
            'data' => [
                'total_revenue' => $revenue,
                'from' => $from,
                'to' => $to
            ]
        ]);
    }

    public function attendance(Request $request)
    {
        $request->validate([
            'from' => 'nullable|date',
            'to' => 'nullable|date'
        ]);

        $from = $request->from ?? now()->startOfMonth();
        $to = $request->to ?? now();

        $count = Attendance::whereBetween('check_in_at', [$from, $to])->count();

        return response()->json([
            'status' => 'success',
            'data' => [
                'total_attendance' => $count,
                'from' => $from,
                'to' => $to
            ]
        ]);
    }

}