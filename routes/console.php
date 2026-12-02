<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Backup otomatis jam 12:00 (efektif tiap 3 hari lewat guard isDue di command).
Schedule::command('db:backup')->dailyAt('12:00');
