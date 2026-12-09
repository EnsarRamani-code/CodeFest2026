<?php

namespace Database\Seeders;

use App\Models\Report;
use App\Models\ReportStatusHistory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class RealisticPrizrenReportsSeeder extends Seeder
{
    public function run(): void
    {
        $moderator = User::query()->where('is_superadmin', true)->first()
            ?? User::query()->where('is_admin', true)->firstOrFail();
        $streetlightReporter = User::query()->where('email', 'blerim.hoxha@fixmyblock.test')->firstOrFail();
        $potholeReporter = User::query()->where('email', 'arta.krasniqi@fixmyblock.test')->firstOrFail();

        $this->createReport([
            'title' => 'Streetlight flickers near Sheshi i Lidhjes',
            'description' => 'The streetlight switches between dim and bright after dark. The photo caught it while it was lit, but the light has been flickering on several evenings and leaves the crossing poorly lit at times.',
            'category' => 'Street lighting',
            'status' => 'In progress',
            'address' => 'Sheshi i Lidhjes, Prizren, Kosovo',
            'latitude' => 42.2126,
            'longitude' => 20.7424,
            'reported_by' => $streetlightReporter->name,
            'user_id' => $streetlightReporter->id,
            'priority' => 'Normal',
            'image_path' => 'reports/prizren-sheshi-i-lidhjes-streetlight.png',
        ], $moderator, Carbon::now()->subDays(3), Carbon::now()->subDays(2));

        $this->createReport([
            'title' => 'Two water-filled potholes near the bus station',
            'description' => 'Two deep potholes collect rainwater on the approach to the central bus station. Drivers are swerving around them, and their depth is hard to judge when they are full of water.',
            'category' => 'Roads & paths',
            'status' => 'Reported',
            'address' => 'Road approach to Prizren central bus station, Kosovo',
            'latitude' => 42.2182,
            'longitude' => 20.7395,
            'reported_by' => $potholeReporter->name,
            'user_id' => $potholeReporter->id,
            'priority' => 'High',
            'image_path' => 'reports/prizren-central-bus-station-potholes.png',
        ], $moderator, Carbon::now()->subHours(8));
    }

    private function createReport(array $attributes, User $moderator, Carbon $createdAt, ?Carbon $progressAt = null): void
    {
        $report = Report::firstOrNew(['title' => $attributes['title'], 'address' => $attributes['address']]);
        if ($report->exists) {
            return;
        }

        $report->fill($attributes + [
            'review_status' => 'approved',
            'reviewed_by' => $moderator->id,
            'reviewed_at' => $createdAt,
            'moderation_note' => null,
        ]);
        $report->forceFill([
            'created_at' => $createdAt,
            'updated_at' => $progressAt ?? $createdAt,
        ])->save();

        ReportStatusHistory::firstOrCreate(
            ['report_id' => $report->id, 'status' => 'Reported'],
            ['created_at' => $createdAt],
        );
        if ($progressAt) {
            ReportStatusHistory::firstOrCreate(
                ['report_id' => $report->id, 'status' => 'In progress'],
                ['created_at' => $progressAt],
            );
        }
    }
}
