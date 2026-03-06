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

        $from = $request->from;
        $to = $request->to;

        return Payment::whereBetween('created_at',[$from,$to])->sum('amount');

    }

    public function attendance(Request $request)
    {

        return Attendance::count();

    }

}