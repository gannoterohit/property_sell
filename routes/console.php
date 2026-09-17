<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(fn () => app(\App\Services\DataMaintenanceService::class)->run(true))
    ->dailyAt('02:30')
    ->name('cleanup-stale-platform-data')
    ->withoutOverlapping();

// Send daily city alerts for new matching rooms
Schedule::command('alerts:send-city --hours=24')
    ->dailyAt('09:00')
    ->name('send-daily-city-alerts')
    ->withoutOverlapping();

// Regenerate static sitemap nightly for fresh Google indexing
Schedule::command('sitemap:generate')
    ->dailyAt('03:00')
    ->name('generate-sitemap')
    ->withoutOverlapping();

// Reset expired featured agencies hourly
Schedule::call(fn () => \App\Models\User::cleanupExpiredFeaturedAgencies())
    ->hourly()
    ->name('cleanup-expired-featured-agencies');

// Automatically deactivate expired listings
Schedule::call(function () {
    \App\Models\Room::where('status', 'active')
        ->whereNotNull('expires_at')
        ->where('expires_at', '<=', now())
        ->update(['status' => 'inactive']);
})->hourly()->name('expire-outdated-room-listings');

// CRON reference:
// * * * * * cd /path-to-apnanest && php artisan schedule:run >> /dev/null 2>&1