<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false);
            $table->boolean('is_superadmin')->default(false);
        });

        // The first existing account owns this single-community installation.
        $owner = DB::table('users')->orderBy('id')->first();
        if ($owner) {
            DB::table('users')->where('id', $owner->id)->update(['is_admin' => true, 'is_superadmin' => true]);
        }
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_admin', 'is_superadmin']);
        });
    }
};
