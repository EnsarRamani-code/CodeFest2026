<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('support_tickets', function (Blueprint $table) {
            $table->foreignId('claimed_by')->nullable()->after('status')->constrained('users')->nullOnDelete();
            $table->timestamp('claimed_at')->nullable()->after('claimed_by');
        });

        Schema::create('support_ticket_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('support_ticket_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('message');
            $table->timestamps();
            $table->index(['support_ticket_id', 'created_at']);
        });

        Schema::create('support_review_pins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('support_ticket_id')->constrained()->cascadeOnDelete();
            $table->foreignId('activity_log_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reviewer_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['support_ticket_id', 'activity_log_id', 'reviewer_id'], 'support_review_pin_unique');
        });

        DB::table('support_tickets')->orderBy('id')->chunkById(100, function ($tickets) {
            foreach ($tickets as $ticket) {
                DB::table('support_ticket_messages')->insert([
                    'support_ticket_id' => $ticket->id,
                    'user_id' => $ticket->user_id,
                    'message' => $ticket->message,
                    'created_at' => $ticket->created_at,
                    'updated_at' => $ticket->created_at,
                ]);
                if ($ticket->support_reply) {
                    DB::table('support_ticket_messages')->insert([
                        'support_ticket_id' => $ticket->id,
                        'user_id' => $ticket->replied_by,
                        'message' => $ticket->support_reply,
                        'created_at' => $ticket->replied_at ?? $ticket->updated_at,
                        'updated_at' => $ticket->replied_at ?? $ticket->updated_at,
                    ]);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('support_review_pins');
        Schema::dropIfExists('support_ticket_messages');
        Schema::table('support_tickets', function (Blueprint $table) {
            $table->dropConstrainedForeignId('claimed_by');
            $table->dropColumn('claimed_at');
        });
    }
};
