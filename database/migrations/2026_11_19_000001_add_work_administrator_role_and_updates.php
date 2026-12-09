<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_work_admin')->default(false)->after('is_support_agent');
        });

        Schema::create('work_status_updates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained()->cascadeOnDelete();
            $table->foreignId('submitted_by')->constrained('users')->cascadeOnDelete();
            $table->string('status', 24);
            $table->string('image_path');
            $table->string('review_status', 24)->default('pending')->index();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->string('review_note', 500)->nullable();
            $table->timestamps();
            $table->index(['report_id', 'review_status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_status_updates');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_work_admin');
        });
    }
};
