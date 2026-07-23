<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Website;

class TrainModelJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 600;

    public function __construct()
    {
        //
    }

    public function handle(): void
    {
        Log::info('==== [START] TRAIN MODEL JOB ====');

        $setting = Website::first();
        if (!$setting || !$setting->api) {
            Log::error('ML Engine Error: Setting API di tabel Website tidak ditemukan!');
            return;
        }

        $baseUrl = rtrim($setting->api, '/'); // Menghilangkan trailing slash jika ada
        Log::info("ML Engine: Menghubungi API Python di URL: {$baseUrl}/api/train");

        try {
            $response = Http::timeout(600)->post("{$baseUrl}/api/train");

            if ($response->successful()) {
                $data = $response->json();
                Log::info('ML Engine SUCCESS: Pelatihan model berhasil!', [
                    'status_code' => $response->status(),
                    'response'    => $data,
                    'MAE_RF'      => $data['mae_random_forest'] ?? null,
                    'MAE_XGB'     => $data['mae_xgboost'] ?? null,
                ]);

                // Memicu Job Prediksi secara langsung
                Log::info('ML Engine: Memicu GeneratePredictionJob...');
                GeneratePredictionJob::dispatch();
            } else {
                Log::error('ML Engine FAILED: API Python mengembalikan error HTTP.', [
                    'status_code' => $response->status(),
                    'response_body' => $response->body()
                ]);
            }
        } catch (\Exception $e) {
            Log::error('ML Engine EXCEPTION: Gagal menghubungkan ke server Python.', [
                'error_message' => $e->getMessage(),
                'trace'         => $e->getTraceAsString()
            ]);
        }

        Log::info('==== [END] TRAIN MODEL JOB ====');
    }
}
