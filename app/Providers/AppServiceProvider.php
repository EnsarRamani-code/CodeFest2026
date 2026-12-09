<?php

namespace App\Providers;

use App\Models\CreditTransaction;
use App\Models\Report;
use App\Models\ReportStatusHistory;
use App\Models\ResolutionClaim;
use App\Models\ShopItem;
use App\Models\ShopOrder;
use App\Models\SupportChangeRequest;
use App\Models\SupportTicket;
use App\Models\SupportPasswordChangeRequest;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        foreach ([User::class, Report::class, ReportStatusHistory::class, ResolutionClaim::class, ShopItem::class, ShopOrder::class, CreditTransaction::class, SupportChangeRequest::class, SupportTicket::class, SupportPasswordChangeRequest::class] as $model) {
            ActivityLogger::watch(new $model());
        }
    }
}
