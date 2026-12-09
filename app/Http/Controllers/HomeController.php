<?php

namespace App\Http\Controllers;

use App\Models\CreditTransaction;
use App\Models\Report;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'reportCount' => Report::where('review_status', 'approved')->count(),
            'resolvedCount' => Report::where('review_status', 'approved')->where('status', 'Resolved')->count(),
            'creditsAwarded' => CreditTransaction::whereIn('source_type', ['report_approval', 'resolution_approval'])->where('amount', '>', 0)->sum('amount'),
        ]);
    }
}
