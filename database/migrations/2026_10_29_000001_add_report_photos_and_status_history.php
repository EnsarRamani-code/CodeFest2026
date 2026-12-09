<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $table->string('image_path')->nullable()->after('user_id');
        });

        Schema::create('report_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained()->cascadeOnDelete();
            $table->string('status');
            $table->timestamp('created_at')->index();
            $table->index(['report_id', 'created_at']);
        });

        \Illuminate\Support\Facades\DB::table('reports')->orderBy('id')->chunk(200, function ($reports) {
            foreach ($reports as $report) {
                $firstAt = $report->created_at ?? now();
                \Illuminate\Support\Facades\DB::table('report_status_histories')->insert([
                    'report_id' => $report->id, 'status' => 'Reported', 'created_at' => $firstAt,
                ]);
                if ($report->status !== 'Reported') {
                    \Illuminate\Support\Facades\DB::table('report_status_histories')->insert([
                        'report_id' => $report->id, 'status' => $report->status, 'created_at' => $report->updated_at ?? $firstAt,
                    ]);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_status_histories');
        Schema::table('reports', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn(['user_id', 'image_path']);
        });
    }
};
