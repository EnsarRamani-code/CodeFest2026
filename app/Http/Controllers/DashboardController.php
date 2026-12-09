<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ReportStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        if ($request->user() && ! $request->user()->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }

        $mapOnly = $request->routeIs('map');
        $reports = Report::query()->with(['workUpdates' => fn ($query) => $query->where('review_status', 'approved')->latest()])->where('review_status', 'approved')
            ->when($request->filled('status') && $request->status !== 'All reports', fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('category') && $request->category !== 'All categories', fn ($query) => $query->where('category', $request->category))
            ->when($request->filled('q'), fn ($query) => $query->where(fn ($q) => $q->where('title', 'like', '%'.$request->q.'%')->orWhere('address', 'like', '%'.$request->q.'%')->orWhere('category', 'like', '%'.$request->q.'%')))
            ->latest()
            ->get()
            ->map(function ($report) {
                $report->image_url = $report->photoUrl();
                $report->after_image_url = $report->workUpdates->first()?->photoUrl();
                $report->after_status = $report->workUpdates->first()?->status;
                $report->illustrative_photo = str_starts_with((string) $report->image_path, 'reports/demo/');

                return $report;
            });

        $trend = [];
        $comparison = [];
        if (! $mapOnly) {
            $trend = $this->statusTrend();
            $now = Carbon::now();
            $thisWeekStart = $now->copy()->startOfWeek(Carbon::MONDAY)->startOfDay();
            $lastWeekEnd = $thisWeekStart->copy()->subDay()->endOfDay();
            $lastWeekStart = $thisWeekStart->copy()->subWeek();
            $reportsForComparison = Report::query()
                ->where('review_status', 'approved')
                ->where('created_at', '>=', $lastWeekStart)
                ->where('created_at', '<=', $now)
                ->where(fn ($query) => $query->whereNull('reviewed_at')->orWhere('reviewed_at', '<=', $now))
                ->with(['statusHistory' => fn ($query) => $query->where('created_at', '<=', $now)->orderBy('created_at')->orderBy('id')])
                ->get();
            $comparison = [
                'before' => [
                    'label' => 'Last week',
                    'range' => $lastWeekStart->format('M j').' – '.$lastWeekEnd->format('M j'),
                    ...$this->resolutionSnapshot($reportsForComparison, $lastWeekStart, $lastWeekEnd),
                ],
                'after' => [
                    'label' => 'This week',
                    'range' => $thisWeekStart->format('M j').' – '.$now->format('M j'),
                    ...$this->resolutionSnapshot($reportsForComparison, $thisWeekStart, $now),
                ],
            ];
        }

        return view($mapOnly ? 'map.index' : 'dashboard', [
            'mapOnly' => $mapOnly,
            'reports' => $reports,
            'totalCount' => $mapOnly ? $reports->count() : Report::where('review_status', 'approved')->count(),
            'openCount' => $mapOnly ? 0 : Report::where('review_status', 'approved')->where('status', 'Reported')->count(),
            'progressCount' => $mapOnly ? 0 : Report::where('review_status', 'approved')->where('status', 'In progress')->count(),
            'resolvedCount' => $mapOnly ? 0 : Report::where('review_status', 'approved')->where('status', 'Resolved')->count(),
            'categories' => $mapOnly ? collect() : Report::where('review_status', 'approved')->select('category')->distinct()->orderBy('category')->pluck('category'),
            'filters' => $request->only(['q', 'status', 'category']),
            'trend' => $trend,
            'comparison' => $comparison,
        ]);
    }

    private function resolutionSnapshot($reports, Carbon $periodStart, Carbon $cutoff): array
    {
        $total = 0;
        $resolved = 0;

        foreach ($reports as $report) {
            if ($report->created_at->lt($periodStart) || $report->created_at->gt($cutoff) || ($report->reviewed_at && $report->reviewed_at->gt($cutoff))) {
                continue;
            }

            $total++;
            $status = 'Reported';
            foreach ($report->statusHistory as $event) {
                if ($event->created_at->lte($cutoff)) {
                    $status = $event->status;
                }
            }
            if ($status === 'Resolved') {
                $resolved++;
            }
        }

        return [
            'total' => $total,
            'resolved' => $resolved,
            'percentage' => $total ? (int) round(100 * $resolved / $total) : 0,
        ];
    }

    private function statusTrend()
    {
        $today = Carbon::today();
        $start = $today->copy()->subDays(6)->startOfDay();
        $end = Carbon::now();
        $daily = collect();
        foreach (range(6, 0) as $daysAgo) {
            $date = $today->copy()->subDays($daysAgo);
            $daily->put($date->toDateString(), [
                'date' => $date->toDateString(),
                'label' => $date->format('D'),
                'reported' => 0,
                'progress' => 0,
                'resolved' => 0,
                'total' => 0,
            ]);
        }

        $events = ReportStatusHistory::query()
            ->whereBetween('created_at', [$start, $end])
            ->whereHas('report', fn ($query) => $query->where('review_status', 'approved')->whereColumn('reports.reviewed_at', '<=', 'report_status_histories.created_at'))
            ->orderBy('created_at')->orderBy('id')->get();

        foreach ($events as $event) {
            $day = $event->created_at->toDateString();
            if (! $daily->has($day)) {
                continue;
            }
            $key = match ($event->status) {
                'Reported' => 'reported',
                'In progress' => 'progress',
                'Resolved' => 'resolved',
                default => null,
            };
            if ($key) {
                $point = $daily->get($day);
                $point[$key]++;
                $point['total']++;
                $daily->put($day, $point);
            }
        }

        return $daily->values();
    }
}
