<?php

namespace App\Jobs;

use App\Models\Produk;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Website;

class GeneratePredictionJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 300;

    public function __construct()
    {
        //
    }

    public function handle(): void
    {
        Log::info('==== [START] GENERATE PREDICTION JOB ====');

        $setting = Website::first();
        if (!$setting || !$setting->api) {
            Log::error('ML Engine Error: Setting API di tabel Website tidak ditemukan!');
            return;
        }

        $baseUrl = rtrim($setting->api, '/');
        $produks = Produk::all();

        if ($produks->isEmpty()) {
            Log::warning('ML Engine WARNING: Tidak ada data produk di database untuk diprediksi.');
            return;
        }

        $hariPrediksi = 7;
        Log::info("ML Engine: Memproses {$produks->count()} produk untuk {$hariPrediksi} hari ke depan.");

        $sukses = 0;
        $gagal = 0;

        foreach ($produks as $produk) {
            for ($i = 1; $i <= $hariPrediksi; $i++) {
                $targetDate = Carbon::now()->addDays($i);

                $payload = [
                    'produk_id'        => $produk->id,
                    'tanggal_prediksi' => $targetDate->format('Y-m-d'),
                    'is_weekend'        => $targetDate->isWeekend() ? 1 : 0,
                    'is_libur_nasional' => 0,
                    'is_ramadhan'       => 0,
                    'is_idul_fitri'     => 0,
                    'is_idul_adha'      => 0,
                    'is_tahun_baru'     => 0,
                ];

                try {
                    $response = Http::timeout(30)->post("{$baseUrl}/api/predict", $payload);

                    if ($response->successful()) {
                        $sukses++;
                        Log::info("ML Engine SUCCESS: Prediksi Produk ID [{$produk->id}] - {$produk->nama} untuk tanggal {$targetDate->format('Y-m-d')} berhasil.", [
                            'res' => $response->json()
                        ]);
                    } else {
                        $gagal++;
                        Log::error("ML Engine FAILED: Gagal prediksi Produk ID [{$produk->id}] tanggal {$targetDate->format('Y-m-d')}", [
                            'status_code' => $response->status(),
                            'response'    => $response->body()
                        ]);
                    }
                } catch (\Exception $e) {
                    $gagal++;
                    Log::error("ML Engine EXCEPTION pada Produk ID [{$produk->id}]: " . $e->getMessage());
                }
            }
        }

        Log::info("ML Engine STATS: Selesai. Total Sukses: {$sukses}, Total Gagal: {$gagal}");
        Log::info('==== [END] GENERATE PREDICTION JOB ====');
    }
}
