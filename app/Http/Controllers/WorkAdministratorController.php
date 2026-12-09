<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\WorkStatusUpdate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class WorkAdministratorController extends Controller
{
    public function index(Request $request)
    {
        $reports = Report::query()
            ->where('review_status', 'approved')
            ->whereRaw('LOWER(TRIM(status)) IN (?, ?)', ['reported', 'in progress'])
            ->orderBy('created_at')
            ->get();

        return view('work-admin.index', [
            'reports' => $reports,
            'mapReports' => $reports->map(fn ($report) => [
                'id' => $report->id,
                'title' => $report->title,
                'status' => $report->status,
                'address' => $report->address,
                'latitude' => $report->latitude,
                'longitude' => $report->longitude,
            ])->values(),
            'updates' => WorkStatusUpdate::with('report')->where('submitted_by', $request->user()->id)->latest()->limit(30)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'report_id' => ['required', 'integer', 'exists:reports,id'],
            'status' => ['required', Rule::in(['In progress', 'Resolved'])],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ]);

        DB::transaction(function () use ($request, $validated) {
            $report = Report::query()->lockForUpdate()->findOrFail($validated['report_id']);
            $isOpen = in_array(mb_strtolower(trim((string) $report->status)), ['reported', 'in progress'], true);
            abort_unless($report->review_status === 'approved' && $isOpen, 422, 'This report is no longer available for a work update.');
            $alreadyPending = WorkStatusUpdate::query()->where('report_id', $report->id)->where('review_status', 'pending')->exists();
            abort_if($alreadyPending, 409, 'A work update for this report is already awaiting review.');

            $imagePath = $request->file('image')->store('work-updates', 'public');
            WorkStatusUpdate::create([
                'report_id' => $report->id,
                'submitted_by' => $request->user()->id,
                'status' => $validated['status'],
                'image_path' => $imagePath,
            ]);
        });

        return back()->with('success', 'Your photo update was sent for review. Its submission time has been recorded.');
    }
}
