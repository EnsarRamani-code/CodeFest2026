<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ResolutionClaim;
use Illuminate\Http\Request;

class MyReportsController extends Controller
{
    public function index(Request $request)
    {
        return view('reports.mine', [
            'reports' => Report::where('user_id', $request->user()->id)->latest()->get(),
            'claims' => ResolutionClaim::with('report')->where('user_id', $request->user()->id)->latest()->get(),
        ]);
    }
}
