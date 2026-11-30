<?php

use App\Models\Report;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('foodloop:auto-reroute', function () {
    $count = Report::autoReroute();
    $this->info("Auto re-route selesai: {$count} laporan dialihkan ke jalur organik.");
})->purpose('Alihkan laporan layak kedaluwarsa yang belum diklaim ke jalur organik');

Schedule::command('foodloop:auto-reroute')->everyFiveMinutes();
