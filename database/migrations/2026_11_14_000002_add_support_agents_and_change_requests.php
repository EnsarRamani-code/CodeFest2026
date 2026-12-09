<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_support_agent')->default(false)->after('is_admin');
        });

        Schema::create('support_change_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('support_agent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('target_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('field', 32);
            $table->text('old_value')->nullable();
            $table->text('new_value');
            $table->string('status', 24)->default('pending')->index();
            $table->timestamp('owner_responded_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->string('review_note', 500)->nullable();
            $table->timestamps();
            $table->index(['target_user_id', 'status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('support_change_requests');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_support_agent');
        });
    }
};
