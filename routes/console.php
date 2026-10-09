<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('shows:play-scheduled')->everyMinute();
Schedule::command('schedules:cleanup')->daily(); // Run every day at midnight to cleanup old schedules
