<?php

namespace App\Services;

use App\Models\Report;
use App\Models\ReportStatusHistory;
use App\Models\ResolutionClaim;
use App\Models\CreditTransaction;
use App\Models\ShopOrder;
use App\Models\SupportChangeRequest;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AccountDeletionService
{
    public function delete(User $user): void
    {
        $privateReportPhotos = Report::where('user_id', $user->id)
            ->whereIn('review_status', ['pending', 'rejected'])
            ->whereNotNull('image_path')->pluck('image_path')->all();
        $resolutionPhotos = ResolutionClaim::where('user_id', $user->id)->pluck('photo_path')->all();

        DB::transaction(function () use ($user) {
            // Record child rows that are removed by database cascade constraints.
            $loggedClaimIds = [];
            foreach ([
                ResolutionClaim::where('user_id', $user->id)->get(),
                ShopOrder::where('user_id', $user->id)->get(),
                CreditTransaction::where('user_id', $user->id)->get(),
            ] as $records) {
                foreach ($records as $record) {
                    if ($record instanceof ResolutionClaim) {
                        $loggedClaimIds[] = $record->id;
                    }
                    ActivityLogger::record('deleted', $record, ['before' => $record->getAttributes()]);
                }
            }
            foreach ($user->tokens()->get() as $token) {
                ActivityLogger::record('deleted', null, ['subject' => 'personal_access_tokens', 'id' => $token->id, 'name' => $token->name]);
            }
            SupportChangeRequest::where('target_user_id', $user->id)
                ->orWhere('support_agent_id', $user->id)
                ->orWhere('reviewed_by', $user->id)
                ->get()->each(function (SupportChangeRequest $change) use ($user) {
                    $updates = [];
                    foreach (['target_user_id', 'support_agent_id', 'reviewed_by'] as $column) {
                        if ($change->{$column} !== null && (int) $change->{$column} === $user->id) {
                            $updates[$column] = null;
                        }
                    }
                    if ((int) $change->target_user_id === $user->id && in_array($change->status, ['pending', 'accepted'], true)) {
                        $updates['status'] = 'rejected';
                        $updates['review_note'] = 'The account was deleted before the request was completed.';
                        $updates['reviewed_at'] = now();
                    }
                    $change->forceFill($updates)->save();
                });

            // Apply reviewer nulling through Eloquent so the audit captures these FK effects.
            Report::where('reviewed_by', $user->id)->get()->each(function (Report $report) {
                $report->forceFill(['reviewed_by' => null])->save();
            });
            ResolutionClaim::where('reviewed_by', $user->id)->get()->each(function (ResolutionClaim $claim) {
                $claim->forceFill(['reviewed_by' => null])->save();
            });
            ShopOrder::where('reviewed_by', $user->id)->get()->each(function (ShopOrder $order) {
                $order->forceFill(['reviewed_by' => null])->save();
            });

            // Keep published community history, but remove the deleted member's identity.
            Report::where('user_id', $user->id)->where('review_status', 'approved')->get()->each(function (Report $report) {
                $report->forceFill(['user_id' => null, 'reported_by' => 'Deleted account'])->save();
            });

            // Remove unpublished submissions, credentials, and user-owned records.
            $privateReports = Report::where('user_id', $user->id)->whereIn('review_status', ['pending', 'rejected'])->get();
            foreach ($privateReports as $report) {
                foreach (ReportStatusHistory::where('report_id', $report->id)->get() as $history) {
                    ActivityLogger::record('deleted', $history, ['before' => $history->getAttributes()]);
                }
                foreach (ResolutionClaim::where('report_id', $report->id)->get() as $claim) {
                    if (! in_array($claim->id, $loggedClaimIds, true)) {
                        ActivityLogger::record('deleted', $claim, ['before' => $claim->getAttributes()]);
                    }
                }
                $report->delete();
            }
            $user->tokens()->delete();
            $user->delete();
        });

        Storage::disk('public')->delete(array_merge($privateReportPhotos, $resolutionPhotos));
    }
}
