<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Maintenance engine runs daily at 07:00 WIB (UTC+7 = 00:00 UTC)
Schedule::command('maintenance:check')->dailyAt('00:00');
