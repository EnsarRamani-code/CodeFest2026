<?php

namespace Database\Seeders;

use App\Models\Report;
use App\Models\ReportStatusHistory;
use App\Models\ShopItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Reserved .test addresses create login-capable demo reporters without impersonating real residents.
        // Use the shared local-demo password: fixmyblock-demo-2026
        $reporters = collect([
            ['name' => 'Arta Krasniqi', 'email' => 'arta.krasniqi@fixmyblock.test'],
            ['name' => 'Luan Berisha', 'email' => 'luan.berisha@fixmyblock.test'],
            ['name' => 'Elira Gashi', 'email' => 'elira.gashi@fixmyblock.test'],
            ['name' => 'Blerim Hoxha', 'email' => 'blerim.hoxha@fixmyblock.test'],
        ])->mapWithKeys(function (array $details) {
            $user = User::firstOrCreate(
                ['email' => $details['email']],
                ['name' => $details['name'], 'password' => 'fixmyblock-demo-2026']
            );

            return [$details['name'] => $user];
        });

        // Reports without an attached account are orphaned demo content. Keep every report
        // submitted by a real account and replace the old, unlinked Budapest sample set.
        Report::whereNull('user_id')->where('reported_by', '!=', 'Deleted account')->delete();

        $rows = [
            ['Pothole by Shadervan Square', 'A deep pothole is forcing cyclists into the road near the busy square.', 'Roads & paths', 'Reported', 'Shadervan Square, Prizren, Kosovo', 42.2132, 20.7397, 'Arta Krasniqi', 'High'],
            ['Streetlight out on Remzi Ademaj Street', 'This lamp has been dark for several evenings on a well-used walking route.', 'Street lighting', 'In progress', 'Remzi Ademaj Street, Prizren, Kosovo', 42.2163, 20.7427, 'Luan Berisha', 'Normal'],
            ['Overflowing bin near the river', 'The public bin is full and litter is spreading along the riverside path.', 'Waste & recycling', 'Reported', 'Lumbardhi riverside path, Prizren, Kosovo', 42.2145, 20.7362, 'Elira Gashi', 'Normal'],
            ['Uneven pavement by the old bridge', 'Several loose paving stones make the crossing difficult for wheelchair users.', 'Accessibility', 'In progress', 'Stone Bridge, Prizren, Kosovo', 42.2135, 20.7407, 'Blerim Hoxha', 'High'],
            ['Blocked rain drain on Tirana Street', 'Water is collecting around a blocked drain after rain.', 'Water & drainage', 'Reported', 'Tirana Street, Prizren, Kosovo', 42.2160, 20.7385, 'Arta Krasniqi', 'Normal'],
            ['Branch blocking the footpath', 'A low branch blocks much of the walking path near the riverside.', 'Parks & trees', 'Reported', 'Near Lumbardhi River, Prizren, Kosovo', 42.2125, 20.7368, 'Luan Berisha', 'Normal'],
            ['Crossing button not responding', 'The pedestrian signal button appears unresponsive at this crossing.', 'Traffic safety', 'Reported', 'Sheshi i Lidhjes, Prizren, Kosovo', 42.2126, 20.7424, 'Elira Gashi', 'High'],
            ['Graffiti on the public notice wall', 'Fresh graffiti covers part of the notice wall beside the square.', 'Public spaces', 'Resolved', 'Mother Teresa Boulevard, Prizren, Kosovo', 42.2138, 20.7388, 'Blerim Hoxha', 'Low'],
            ['Loose drain cover near the market', 'The cover rocks when people step on it and could cause someone to trip.', 'Water & drainage', 'In progress', 'Bazaar area, Prizren, Kosovo', 42.2115, 20.7390, 'Arta Krasniqi', 'Normal'],
            ['Playground swing needs attention', 'One swing chain looks worn; please inspect it before it becomes unsafe.', 'Parks & trees', 'Reported', 'City Park, Prizren, Kosovo', 42.2151, 20.7344, 'Luan Berisha', 'Normal'],
            ['Litter at the bus stop', 'Several bags of litter have been left beside the central bus stop.', 'Waste & recycling', 'Resolved', 'Central bus station, Prizren, Kosovo', 42.2186, 20.7391, 'Elira Gashi', 'Low'],
            ['Curb ramp blocked by a parked car', 'A vehicle is blocking the accessible curb ramp at the crossing.', 'Accessibility', 'Reported', 'Adem Jashari Street, Prizren, Kosovo', 42.2149, 20.7437, 'Blerim Hoxha', 'High'],
        ];

        $moderatorId = User::where('is_superadmin', true)->value('id');
        $demoPhotos = [
            'Roads & paths' => 'reports/demo/pothole-before.jpg',
            'Street lighting' => 'reports/demo/streetlight-before.jpg',
            'Waste & recycling' => 'reports/demo/overflowing-bin-before.jpg',
            'Accessibility' => 'reports/demo/cracked-pavement-before.jpg',
            'Water & drainage' => 'reports/demo/cracked-pavement-before.jpg',
            'Parks & trees' => 'reports/demo/cracked-pavement-before.jpg',
            'Traffic safety' => 'reports/demo/streetlight-before.jpg',
            'Public spaces' => 'reports/demo/cracked-pavement-before.jpg',
        ];
        foreach ($rows as $index => [$title, $description, $category, $status, $address, $latitude, $longitude, $reporterName, $priority]) {
            $createdAt = Carbon::today()->subDays(6 - ($index % 7))->setTime(6 + ($index % 3), 20);
            $report = Report::firstOrNew(['title' => $title, 'address' => $address]);
            $report->fill([
                'description' => $description,
                'category' => $category,
                'status' => $status,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'image_path' => $demoPhotos[$category] ?? 'reports/demo/cracked-pavement-before.jpg',
                'reported_by' => $reporters[$reporterName]->name,
                'user_id' => $reporters[$reporterName]->id,
                'priority' => $priority,
                'review_status' => 'approved',
                'reviewed_by' => $moderatorId,
                'reviewed_at' => $createdAt,
                'moderation_note' => null,
            ]);
            $report->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt])->save();

            ReportStatusHistory::firstOrCreate(
                ['report_id' => $report->id, 'status' => 'Reported'],
                ['created_at' => $createdAt]
            );
            if ($status !== 'Reported') {
                ReportStatusHistory::firstOrCreate(
                    ['report_id' => $report->id, 'status' => $status],
                    ['created_at' => $createdAt->copy()->addHours(1 + ($index % 3))]
                );
            }
        }

        foreach ([
            ['Ashley Colorama Yellow Mug', 'A small everyday ceramic mug from an online retailer. Product request value follows the displayed listing estimate.', 368, 'Ashley HomeStore Armenia', 'https://ashleyhome.am/cdn/shop/files/e-2025-06-19T151911.349.png?v=1750332019', 'https://ashleyhome.am/en/products/colorama-yellow-mug'],
            ['Ashley Colorama Red Mug', 'A bright ceramic mug from the same online shop. Product requests are confirmed locally before fulfilment.', 450, 'Ashley HomeStore Armenia', 'https://ashleyhome.am/cdn/shop/files/e-2025-06-19T182029.682.png?v=1750342918', 'https://ashleyhome.am/en/products/colorama-big-red-mug'],
            ['Contigo FreeFlow 1 L Bottle', 'A reusable leak-resistant bottle with one-handed drinking. Final stock and delivery are confirmed before fulfilment.', 3750, 'Stein Schwimmsport', 'https://www.stein-schwimmsport.de/cdn/shop/files/2155963_FreeFlowTritan_Charcoal_0001_withshadow.jpg?v=1698931861', 'https://www.stein-schwimmsport.de/collections/dies-und-das/products/contigo-flasche-freeflow'],
        ] as [$name, $description, $credits, $store, $imageUrl, $productUrl]) {
            ShopItem::firstOrCreate(['name' => $name], [
                'description' => $description,
                'price_credits' => $credits,
                'available' => true,
                'store_name' => $store,
                'image_url' => $imageUrl,
                'product_url' => $productUrl,
            ]);
        }
        foreach ([
            ['€1 local reward', 'Request a small local voucher or treat. An admin confirms the local fulfilment details.', 150],
            ['€2 neighborhood reward', 'Request a slightly bigger local reward. An admin confirms the local fulfilment details.', 300],
            ['€3 community reward', 'Request a community reward worth three euros. An admin confirms the local fulfilment details.', 450],
        ] as [$name, $description, $credits]) {
            ShopItem::firstOrCreate(['name' => $name], ['description' => $description, 'price_credits' => $credits, 'available' => true]);
        }

        $this->call(KosovoCityReportsSeeder::class);
    }
}
