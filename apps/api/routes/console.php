<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Newsletter Scheduling
|--------------------------------------------------------------------------
|
| These scheduled tasks handle automatic newsletter sending.
|
*/

// Send scheduled newsletters - runs every minute to check for due newsletters
Schedule::command('newsletters:send-scheduled')
    ->everyMinute()
    ->withoutOverlapping()
    ->appendOutputTo(storage_path('logs/newsletters.log'));

// Process newsletter automations - runs every minute
Schedule::command('newsletters:process-automations')
    ->everyMinute()
    ->withoutOverlapping()
    ->appendOutputTo(storage_path('logs/newsletters.log'));

// Generate weekly newsletter every Monday at 8:00 AM
Schedule::command('newsletters:generate-weekly --send')
    ->weeklyOn(1, '08:00') // Monday at 8:00
    ->withoutOverlapping()
    ->appendOutputTo(storage_path('logs/newsletters.log'));

// Generate new listings newsletter daily at 10:00 AM (if there are new listings)
Schedule::command('newsletters:generate-new-listings --hours=24 --send')
    ->dailyAt('10:00')
    ->withoutOverlapping()
    ->appendOutputTo(storage_path('logs/newsletters.log'));

// Remove expired featured estates daily
Schedule::command('estates:remove-expired-featured')
    ->dailyAt('00:05')
    ->withoutOverlapping();

// Charge daily credits for active estate boosts
Schedule::command('boosts:charge-daily')
    ->dailyAt('00:01')
    ->withoutOverlapping()
    ->appendOutputTo(storage_path('logs/boosts.log'));
