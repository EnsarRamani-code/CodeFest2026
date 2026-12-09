<?php

namespace Database\Seeders;

use App\Models\Report;
use App\Models\ReportStatusHistory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class KosovoCityReportsSeeder extends Seeder
{
    public function run(): void
    {
        $moderator = User::query()->where('is_superadmin', true)->first()
            ?? User::query()->where('is_admin', true)->first();
        $reporters = User::query()->whereIn('email', [
            'arta.krasniqi@fixmyblock.test',
            'luan.berisha@fixmyblock.test',
            'elira.gashi@fixmyblock.test',
            'blerim.hoxha@fixmyblock.test',
        ])->get()->keyBy('email');

        if ($reporters->count() < 4) {
            throw new \RuntimeException('Run DatabaseSeeder first to create the local demo reporter accounts.');
        }

        $photoByCategory = [
            'Roads & paths' => 'reports/demo/pothole-before.jpg',
            'Street lighting' => 'reports/demo/streetlight-before.jpg',
            'Waste & recycling' => 'reports/demo/overflowing-bin-before.jpg',
            'Accessibility' => 'reports/demo/cracked-pavement-before.jpg',
            'Water & drainage' => 'reports/demo/cracked-pavement-before.jpg',
            'Parks & trees' => 'reports/demo/cracked-pavement-before.jpg',
            'Traffic safety' => 'reports/demo/streetlight-before.jpg',
            'Public spaces' => 'reports/demo/cracked-pavement-before.jpg',
        ];
        Report::query()->whereIn('user_id', $reporters->pluck('id'))->whereNull('image_path')->get()
            ->each(function (Report $report) use ($photoByCategory) {
                $report->forceFill(['image_path' => $photoByCategory[$report->category] ?? 'reports/demo/cracked-pavement-before.jpg'])->saveQuietly();
            });

        $rows = [
            [
                'title' => 'Damaged paving on Mother Teresa Boulevard',
                'description' => 'Several paving slabs are loose along this busy pedestrian stretch and shift when stepped on.',
                'category' => 'Accessibility', 'status' => 'Reported',
                'address' => 'Mother Teresa Boulevard, Prishtina, Kosovo',
                'latitude' => 42.6627, 'longitude' => 21.1655, 'priority' => 'Normal', 'reporter' => 'arta.krasniqi@fixmyblock.test',
                'photo' => 'reports/demo/cracked-pavement-before.jpg',
            ],
            [
                'title' => 'Overflowing public bin by Skanderbeg Square',
                'description' => 'The litter bin near the square is overflowing after the weekend and paper is spreading into the walkway.',
                'category' => 'Waste & recycling', 'status' => 'In progress',
                'address' => 'Skanderbeg Square, Prishtina, Kosovo',
                'latitude' => 42.6622, 'longitude' => 21.1658, 'priority' => 'Normal', 'reporter' => 'luan.berisha@fixmyblock.test',
                'photo' => 'reports/demo/overflowing-bin-before.jpg',
            ],
            [
                'title' => 'Pothole at the Peja bazaar approach',
                'description' => 'A broken patch of asphalt has formed near the market entrance and forces cyclists toward moving traffic.',
                'category' => 'Roads & paths', 'status' => 'Reported',
                'address' => 'Old Bazaar, Peja, Kosovo',
                'latitude' => 42.6591, 'longitude' => 20.2882, 'priority' => 'High', 'reporter' => 'elira.gashi@fixmyblock.test',
                'photo' => 'reports/demo/pothole-before.jpg',
            ],
            [
                'title' => 'Streetlight out near Peja town park',
                'description' => 'One lamp on the park-side footpath has not been working for several nights.',
                'category' => 'Street lighting', 'status' => 'In progress',
                'address' => 'Town Park, Peja, Kosovo',
                'latitude' => 42.6599, 'longitude' => 20.2921, 'priority' => 'Normal', 'reporter' => 'blerim.hoxha@fixmyblock.test',
                'photo' => 'reports/demo/streetlight-before.jpg',
            ],
            [
                'title' => 'Blocked drain beside the Ibër riverside walk',
                'description' => 'Leaves and litter are covering the drain grate, leaving standing water along the pedestrian route.',
                'category' => 'Water & drainage', 'status' => 'Reported',
                'address' => 'Ibër Riverside Walk, Mitrovica, Kosovo',
                'latitude' => 42.8856, 'longitude' => 20.8668, 'priority' => 'Normal', 'reporter' => 'arta.krasniqi@fixmyblock.test',
                'photo' => 'reports/demo/overflowing-bin-before.jpg',
            ],
            [
                'title' => 'Uneven curb ramp near Mitrovica city square',
                'description' => 'The curb ramp has a broken edge and a steep lip that makes wheelchair access difficult.',
                'category' => 'Accessibility', 'status' => 'In progress',
                'address' => 'City Square, Mitrovica, Kosovo',
                'latitude' => 42.8852, 'longitude' => 20.8682, 'priority' => 'High', 'reporter' => 'luan.berisha@fixmyblock.test',
                'photo' => 'reports/demo/cracked-pavement-before.jpg',
            ],
            [
                'title' => 'Crossing signal button is unresponsive',
                'description' => 'The pedestrian crossing call button does not appear to activate the crossing signal.',
                'category' => 'Traffic safety', 'status' => 'Reported',
                'address' => 'Dëshmorët e Kombit Boulevard, Prizren, Kosovo',
                'latitude' => 42.2130, 'longitude' => 20.7415, 'priority' => 'High', 'reporter' => 'elira.gashi@fixmyblock.test',
                'photo' => 'reports/demo/cracked-pavement-before.jpg',
            ],
            [
                'title' => 'Loose paving near the Prizren riverside path',
                'description' => 'A few paving stones have lifted near the riverside and create a trip hazard for pedestrians.',
                'category' => 'Roads & paths', 'status' => 'Reported',
                'address' => 'Lumbardhi riverside path, Prizren, Kosovo',
                'latitude' => 42.2141, 'longitude' => 20.7371, 'priority' => 'Normal', 'reporter' => 'blerim.hoxha@fixmyblock.test',
                'photo' => 'reports/demo/pothole-before.jpg',
            ],
            [
                'title' => 'Damaged pavement beside Ferizaj station',
                'description' => 'The pavement edge is broken at the station approach, narrowing the accessible route.',
                'category' => 'Accessibility', 'status' => 'Reported',
                'address' => 'Railway station approach, Ferizaj, Kosovo',
                'latitude' => 42.3704, 'longitude' => 21.1555, 'priority' => 'Normal', 'reporter' => 'arta.krasniqi@fixmyblock.test',
                'photo' => 'reports/demo/cracked-pavement-before.jpg',
            ],
            [
                'title' => 'Streetlight flickering on Ahmet Kaçiku Street',
                'description' => 'The streetlight flickers and goes dark intermittently after sunset on this residential block.',
                'category' => 'Street lighting', 'status' => 'In progress',
                'address' => 'Ahmet Kaçiku Street, Ferizaj, Kosovo',
                'latitude' => 42.3717, 'longitude' => 21.1571, 'priority' => 'Normal', 'reporter' => 'luan.berisha@fixmyblock.test',
                'photo' => 'reports/demo/streetlight-before.jpg',
            ],
            [
                'title' => 'Overflowing bin at Gjilan city park entrance',
                'description' => 'The public bin is full and lightweight litter has blown along the park entrance path.',
                'category' => 'Waste & recycling', 'status' => 'Reported',
                'address' => 'City Park entrance, Gjilan, Kosovo',
                'latitude' => 42.4610, 'longitude' => 21.4690, 'priority' => 'Low', 'reporter' => 'elira.gashi@fixmyblock.test',
                'photo' => 'reports/demo/overflowing-bin-before.jpg',
            ],
            [
                'title' => 'Pothole near Gjilan central bus station',
                'description' => 'A pothole has opened at the road edge close to the bus station and is difficult to see after rain.',
                'category' => 'Roads & paths', 'status' => 'In progress',
                'address' => 'Central bus station, Gjilan, Kosovo',
                'latitude' => 42.4630, 'longitude' => 21.4680, 'priority' => 'High', 'reporter' => 'blerim.hoxha@fixmyblock.test',
                'photo' => 'reports/demo/pothole-before.jpg',
            ],
            [
                'title' => 'Loose stone on the Gjakova old bazaar walkway',
                'description' => 'A loose stone rocks underfoot in the pedestrian lane and could catch a shoe or mobility aid.',
                'category' => 'Roads & paths', 'status' => 'Reported',
                'address' => 'Old Bazaar, Gjakova, Kosovo',
                'latitude' => 42.3800, 'longitude' => 20.4303, 'priority' => 'Normal', 'reporter' => 'arta.krasniqi@fixmyblock.test',
                'photo' => 'reports/demo/cracked-pavement-before.jpg',
            ],
            [
                'title' => 'Blocked storm drain near Gjakova park',
                'description' => 'The storm drain is covered by leaves and standing water is beginning to collect at the curb.',
                'category' => 'Water & drainage', 'status' => 'Reported',
                'address' => 'City Park, Gjakova, Kosovo',
                'latitude' => 42.3820, 'longitude' => 20.4287, 'priority' => 'Normal', 'reporter' => 'luan.berisha@fixmyblock.test',
                'photo' => 'reports/demo/overflowing-bin-before.jpg',
            ],
        ];

        foreach ($rows as $index => $row) {
            $reporter = $reporters->get($row['reporter']);
            $createdAt = Carbon::now()->subDays(($index * 2) % 7)->subHours(($index * 3) % 12);
            $report = Report::firstOrNew(['title' => $row['title'], 'address' => $row['address']]);
            if ($report->exists) {
                if (! $report->image_path) {
                    $report->forceFill(['image_path' => $row['photo']])->saveQuietly();
                }

                continue;
            }

            $report->fill([
                'title' => $row['title'],
                'description' => $row['description'],
                'category' => $row['category'],
                'status' => $row['status'],
                'address' => $row['address'],
                'latitude' => $row['latitude'],
                'longitude' => $row['longitude'],
                'reported_by' => $reporter->name,
                'user_id' => $reporter->id,
                'priority' => $row['priority'],
                'image_path' => $row['photo'],
                'review_status' => 'approved',
                'reviewed_by' => $moderator?->id,
                'reviewed_at' => $createdAt,
            ]);
            $report->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt])->save();

            ReportStatusHistory::firstOrCreate(
                ['report_id' => $report->id, 'status' => 'Reported'],
                ['created_at' => $createdAt],
            );
            if ($row['status'] === 'In progress') {
                ReportStatusHistory::firstOrCreate(
                    ['report_id' => $report->id, 'status' => 'In progress'],
                    ['created_at' => $createdAt->copy()->addHours(2)],
                );
            }
        }
    }
}
