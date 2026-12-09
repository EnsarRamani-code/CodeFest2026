<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\ReportStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReportController extends Controller
{
    public function create()
    {
        return view('reports.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:2000'],
            'category' => ['required', 'in:Accessibility,Parks & trees,Public spaces,Roads & paths,Street lighting,Traffic safety,Waste & recycling,Water & drainage'],
            'address' => ['required', 'string', 'max:180'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        if ($this->looksLikeDuplicate($validated)) {
            return back()->withInput()->withErrors(['title' => 'A very similar issue has already been reported nearby. Please check the community map before submitting another report.']);
        }

        $path = $request->file('photo')->store('reports', 'public');
        $report = Report::create([
            'title' => $validated['title'], 'description' => $validated['description'], 'category' => $validated['category'],
            'status' => 'Reported', 'review_status' => 'pending', 'address' => $validated['address'],
            'latitude' => $validated['latitude'], 'longitude' => $validated['longitude'],
            'reported_by' => $request->user()->name, 'priority' => 'Normal', 'image_path' => $path, 'user_id' => $request->user()->id,
        ]);
        ReportStatusHistory::create(['report_id' => $report->id, 'status' => 'Reported', 'created_at' => $report->created_at]);

        return redirect()->route('my-reports')->with('success', 'Your report is in the review queue. It will appear on the community map after a moderator checks it.');
    }

    private function looksLikeDuplicate(array $newReport): bool
    {
        $title = Str::of($newReport['title'])->lower()->replaceMatches('/[^\pL\pN ]/u', ' ')->squish()->toString();
        $nearbyReports = Report::whereIn('review_status', ['pending', 'approved'])
            ->where('category', $newReport['category'])
            ->get(['title', 'latitude', 'longitude']);

        foreach ($nearbyReports as $existing) {
            $distance = $this->distanceInMeters((float) $newReport['latitude'], (float) $newReport['longitude'], (float) $existing->latitude, (float) $existing->longitude);
            $existingTitle = Str::of($existing->title)->lower()->replaceMatches('/[^\pL\pN ]/u', ' ')->squish()->toString();
            similar_text($title, $existingTitle, $similarity);

            if (($distance <= 250 && $similarity >= 82) || ($distance <= 35 && $similarity >= 55)) {
                return true;
            }
        }

        return false;
    }

    private function distanceInMeters(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earth = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return $earth * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}
