<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('location_tracking_enabled')->default(true)->after('location');
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->string('geo_location', 64)->nullable()->after('changes');
        });
    }

    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropColumn('geo_location');
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('location_tracking_enabled');
        });
    }
};
