<?php

namespace App\Jobs;

use App\Models\Produk;
use App\Models\RiwayatTraining;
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

    public $timeout = 120;

    protected ?int $riwayatId;

    /**
     * @param int|null $riwayatId ID riwayat training terkait (opsional)
     */
    public function __construct(?int $riwayatId = null)
    {
        $this->riwayatId = $riwayatId;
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
        $items = [];

        foreach ($produks as $produk) {
            for ($i = 1; $i <= $hariPrediksi; $i++) {
                $targetDate = Carbon::now()->addDays($i);
                $day = (int) $targetDate->day;
                $monthDay = $targetDate->format('m-d');

                // Deteksi otomatis tanggal gajian (awal bulan 1-5 & akhir bulan 25-31)
                $isGajian = ($day >= 25 || $day <= 5) ? 1 : 0;
                $isTahunBaru = ($monthDay === '01-01') ? 1 : 0;
                // Libur nasional tetap (Tahun Baru, Hari Buruh, Kemerdekaan, Natal)
                $fixedHolidays = ['01-01', '05-01', '08-17', '12-25'];
                $isLiburNasional = in_array($monthDay, $fixedHolidays, true) ? 1 : 0;

                $items[] = [
                    'produk_id'         => $produk->id,
                    'kategori_id'       => $produk->kategori_id ?? 0,
                    'tanggal_prediksi'  => $targetDate->format('Y-m-d'),
                    'is_weekend'        => $targetDate->isWeekend() ? 1 : 0,
                    'is_gajian'         => $isGajian,
                    'is_libur_nasional' => $isLiburNasional,
                    'is_ramadhan'       => 0,
                    'is_idul_fitri'     => 0,
                    'is_idul_adha'      => 0,
                    'is_tahun_baru'     => $isTahunBaru,
                ];
            }
        }

        Log::info('ML Engine: Mengirim ' . count($items) . ' prediksi sekaligus lewat /api/predict/batch.');

        try {
            $response = Http::timeout(120)->post("{$baseUrl}/api/predict/batch", [
                'items' => $items,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                Log::info('ML Engine SUCCESS: Batch prediksi berhasil.', [
                    'jumlah_hasil' => $data['count'] ?? null,
                ]);

                // Simpan snapshot payload hasil prediksi ke riwayat training jika ada
                if ($this->riwayatId) {
                    $riwayat = RiwayatTraining::find($this->riwayatId);
                    if ($riwayat) {
                        $riwayat->update([
                            'prediksi_payload' => [
                                'total_item_prediksi' => count($items),
                                'batch_status'        => 'success',
                                'response_count'      => $data['count'] ?? count($items),
                                'timestamp'           => now()->toDateTimeString(),
                            ],
                        ]);
                    }
                }
            } else {
                Log::error('ML Engine FAILED: Batch prediksi gagal.', [
                    'status_code'   => $response->status(),
                    'response_body' => $response->body(),
                ]);
            }
        } catch (\Exception $e) {
            Log::error('ML Engine EXCEPTION saat batch prediksi: ' . $e->getMessage());
        }

        Log::info('==== [END] GENERATE PREDICTION JOB ====');
    }
}
