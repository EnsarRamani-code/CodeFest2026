<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ResolutionClaim;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResolutionClaimController extends Controller
{
    public function create(Report $report)
    {
        abort_unless($report->review_status === 'approved', 404);
        abort_if($report->status === 'Resolved', 404);
        if (ResolutionClaim::where('report_id', $report->id)->whereIn('status', ['pending', 'approved'])->exists()) {
            return redirect()->route('my-reports')->with('success', 'A neighbor has already submitted a fix suggestion for moderator review.');
        }
        return view('reports.resolution', compact('report'));
    }

    public function store(Request $request, Report $report)
    {
        abort_unless($report->review_status === 'approved', 404);
        abort_if($report->status === 'Resolved', 404);
        $validated = $request->validate([
            'description' => ['required', 'string', 'max:1000'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        $created = DB::transaction(function () use ($request, $report, $validated) {
            $lockedReport = Report::lockForUpdate()->findOrFail($report->id);
            abort_unless($lockedReport->review_status === 'approved', 404);
            abort_if($lockedReport->status === 'Resolved', 404);
            if (ResolutionClaim::where('report_id', $lockedReport->id)->whereIn('status', ['pending', 'approved'])->exists()) return false;
            ResolutionClaim::create([
                'report_id' => $lockedReport->id,
                'user_id' => $request->user()->id,
                'photo_path' => $request->file('photo')->store('resolution-evidence', 'public'),
                'description' => $validated['description'],
                'status' => 'pending',
            ]);
            return true;
        });
        return redirect()->route('my-reports')->with('success', $created
            ? 'Your resolution suggestion is waiting for moderator review.'
            : 'A neighbor has already submitted a fix suggestion for moderator review.');
    }
}
