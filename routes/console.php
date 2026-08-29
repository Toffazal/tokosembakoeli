<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Jobs\TrainModelJob;
use App\Jobs\GeneratePredictionJob;
use Illuminate\Support\Facades\Schedule;

use App\Models\Website;
use Illuminate\Support\Facades\Schema;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Mengambil waktu jadwal training dari database (fallback: 00:00)
$jadwalTraining = '00:00';
try {
    if (Schema::hasTable('website')) {
        $setting = Website::first();
        if ($setting && !empty($setting->jadwal_training)) {
            $jadwalTraining = trim($setting->jadwal_training);
        }
    }
} catch (\Throwable $e) {
    $jadwalTraining = '00:00';
}

// Training Model AI dijalankan setiap hari sesuai jam yang diatur di database
Schedule::job(new TrainModelJob)->dailyAt($jadwalTraining);

// Menjalankan queue worker setiap menit untuk memproses job dalam antrean
// --stop-when-empty: Worker berhenti otomatis setelah antrean kosong
// withoutOverlapping: Mencegah duplicate process jika job sebelumnya masih berjalan
Schedule::command('queue:work --stop-when-empty')
    ->everyMinute()
    ->withoutOverlapping();

