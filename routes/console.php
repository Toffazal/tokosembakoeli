<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Jobs\TrainModelJob;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Dijalankan setiap hari jam 00:00 (Tengah Malam)
Schedule::job(new TrainModelJob)->dailyAt('00:00');

// Dijalankan setiap menit untuk uji coba
// Schedule::job(new TrainModelJob)->everyMinute();
