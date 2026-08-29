<?php

namespace App\Jobs;

use App\Models\Produk;
use App\Models\RiwayatTraining;
use App\Models\Transaksi;
use App\Models\Website;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TrainModelJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 30;

    protected string $tipePemicu;
    protected ?int $userId;

    /**
     * @param string $tipePemicu 'otomatis' atau 'manual'
     * @param int|null $userId ID user admin yang memicu jika manual
     */
    public function __construct(string $tipePemicu = 'otomatis', ?int $userId = null)
    {
        $this->tipePemicu = $tipePemicu;
        $this->userId     = $userId;
    }

    public function handle(): void
    {
        Log::info('==== [START] TRAIN MODEL JOB ====');

        $setting = Website::first();
        if (!$setting || !$setting->api) {
            Log::error('ML Engine Error: Setting API di tabel Website tidak ditemukan!');
            return;
        }

        $baseUrl = rtrim($setting->api, '/');

        // Buat record riwayat training baru
        $kodeTraining = 'TRN-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4));
        $riwayat = RiwayatTraining::create([
            'kode_training'      => $kodeTraining,
            'tipe_pemicu'        => $this->tipePemicu,
            'user_id'            => $this->userId,
            'status'             => 'running',
            'waktu_mulai'        => now(),
            'total_transaksi'    => Transaksi::count(),
            'total_produk'       => Produk::count(),
            'tanggal_data_awal'  => Transaksi::min('tanggal'),
            'tanggal_data_akhir' => Transaksi::max('tanggal'),
        ]);

        Log::info("ML Engine: Memicu training di {$baseUrl}/api/train", [
            'kode_training' => $kodeTraining,
            'riwayat_id'    => $riwayat->id,
        ]);

        try {
            $response = Http::timeout(30)->post("{$baseUrl}/api/train");

            if ($response->status() === 202 || $response->successful()) {
                $data = $response->json();
                Log::info('ML Engine: Training berhasil dimulai di background Python.', [
                    'job_id'   => $data['job_id'] ?? null,
                    'response' => $data,
                ]);

                // Pantau status secara berkala dan bawa riwayat ID
                CheckTrainingStatusJob::dispatch($baseUrl, $riwayat->id)->delay(now()->addSeconds(30));
            } elseif ($response->status() === 409) {
                Log::warning('ML Engine: Training lain sedang berjalan, dilewati kali ini.', [
                    'response' => $response->json(),
                ]);

                $riwayat->update([
                    'status'        => 'failed',
                    'waktu_selesai' => now(),
                    'durasi_detik'  => 0,
                    'pesan_error'   => 'Training lain sedang berjalan di server Python (HTTP 409)',
                ]);
            } else {
                $errMsg = 'API Python mengembalikan error HTTP ' . $response->status() . ': ' . $response->body();
                Log::error('ML Engine FAILED: ' . $errMsg);

                $riwayat->update([
                    'status'        => 'failed',
                    'waktu_selesai' => now(),
                    'durasi_detik'  => 0,
                    'pesan_error'   => $errMsg,
                ]);
            }
        } catch (\Exception $e) {
            Log::error('ML Engine EXCEPTION: Gagal menghubungkan ke server Python.', [
                'error_message' => $e->getMessage(),
            ]);

            $riwayat->update([
                'status'        => 'failed',
                'waktu_selesai' => now(),
                'durasi_detik'  => 0,
                'pesan_error'   => $e->getMessage(),
            ]);
        }

        Log::info('==== [END] TRAIN MODEL JOB ====');
    }
}
