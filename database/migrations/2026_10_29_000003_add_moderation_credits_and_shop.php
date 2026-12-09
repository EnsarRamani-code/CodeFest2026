<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->string('review_status', 20)->default('pending')->after('status')->index();
            $table->foreignId('reviewed_by')->nullable()->after('user_id')->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->string('moderation_note', 500)->nullable();
        });
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedInteger('credit_balance')->default(0);
        });
        Schema::create('resolution_claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('report_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('photo_path');
            $table->text('description');
            $table->string('status', 20)->default('pending')->index();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->string('moderation_note', 500)->nullable();
            $table->timestamps();
            $table->index(['report_id', 'user_id', 'status']);
        });
        Schema::create('credit_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->integer('amount');
            $table->unsignedInteger('balance_after');
            $table->string('source_type', 40);
            $table->unsignedBigInteger('source_id');
            $table->string('description', 180);
            $table->timestamps();
            $table->unique(['source_type', 'source_id', 'user_id'], 'credit_source_once');
            $table->index(['user_id', 'created_at']);
        });
        Schema::create('shop_items', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->text('description');
            $table->unsignedInteger('price_credits');
            $table->boolean('available')->default(true);
            $table->timestamps();
        });
        Schema::create('shop_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('shop_item_id')->constrained()->restrictOnDelete();
            $table->unsignedInteger('credits_spent');
            $table->decimal('euro_value', 8, 2);
            $table->string('status', 20)->default('requested')->index();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        DB::table('reports')->update(['review_status' => 'approved', 'reviewed_at' => DB::raw('created_at')]);
    }

    public function down(): void
    {
        Schema::dropIfExists('shop_orders');
        Schema::dropIfExists('shop_items');
        Schema::dropIfExists('credit_transactions');
        Schema::dropIfExists('resolution_claims');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('credit_balance');
        });
        Schema::table('reports', function (Blueprint $table) {
            $table->dropForeign(['reviewed_by']);
            $table->dropIndex(['review_status']);
            $table->dropColumn(['review_status', 'reviewed_at', 'moderation_note', 'reviewed_by']);
        });
    }
};
