<?php

namespace App\Jobs;

use App\Models\PrediksiPenjualan;
use App\Models\RiwayatTraining;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CheckTrainingStatusJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 30;

    protected string $baseUrl;
    protected ?int $riwayatId;
    protected int $attempt;
    protected int $maxAttempts;

    /**
     * @param string $baseUrl
     * @param int|null $riwayatId ID dari tabel riwayat_training
     * @param int $attempt Percobaan ke berapa
     * @param int $maxAttempts Batas maksimal polling
     */
    public function __construct(string $baseUrl, ?int $riwayatId = null, int $attempt = 1, int $maxAttempts = 20)
    {
        $this->baseUrl     = $baseUrl;
        $this->riwayatId   = $riwayatId;
        $this->attempt     = $attempt;
        $this->maxAttempts = $maxAttempts;
    }

    public function handle(): void
    {
        $riwayat = $this->riwayatId ? RiwayatTraining::find($this->riwayatId) : null;

        try {
            $response = Http::timeout(30)->get("{$this->baseUrl}/api/train/status");

            if (!$response->successful()) {
                Log::error('ML Engine: Gagal mengambil status training.', [
                    'status_code' => $response->status(),
                ]);
                return;
            }

            $data   = $response->json();
            $status = $data['status'] ?? 'unknown';

            if ($status === 'running') {
                if ($this->attempt >= $this->maxAttempts) {
                    Log::error('ML Engine: Training belum selesai setelah batas waktu polling, berhenti mengecek.', [
                        'attempts' => $this->attempt,
                    ]);

                    if ($riwayat) {
                        $waktuSelesai = now();
                        $riwayat->update([
                            'status'        => 'failed',
                            'waktu_selesai' => $waktuSelesai,
                            'durasi_detik'  => Carbon::parse($riwayat->waktu_mulai)->diffInSeconds($waktuSelesai),
                            'pesan_error'   => 'Timeout: Training melebihi batas waktu maksimal polling (' . ($this->maxAttempts * 30) . ' detik)',
                        ]);
                    }
                    return;
                }

                Log::info("ML Engine: Training masih berjalan (percobaan {$this->attempt}/{$this->maxAttempts}), cek lagi 30 detik.");
                self::dispatch($this->baseUrl, $this->riwayatId, $this->attempt + 1, $this->maxAttempts)
                    ->delay(now()->addSeconds(30));
                return;
            }

            if ($status === 'success') {
                Log::info('ML Engine SUCCESS: Training selesai.', ['response' => $data]);

                if ($riwayat) {
                    $waktuSelesai = now();
                    $durasiDetik  = Carbon::parse($riwayat->waktu_mulai)->diffInSeconds($waktuSelesai);

                    // Ambil metrics dari result atau metrics
                    $result = $data['result'] ?? ($data['metrics'] ?? $data);

                    $maeRf   = $result['mae_random_forest_global']
                        ?? ($result['mae_rf'] ?? ($result['rf_mae'] ?? ($result['rf']['mae'] ?? null)));
                    $rmseRf  = $result['rmse_random_forest_global']
                        ?? ($result['rmse_rf'] ?? ($result['rf_rmse'] ?? ($result['rf']['rmse'] ?? null)));
                    $r2Rf    = $result['r2_random_forest_global']
                        ?? ($result['r2_rf'] ?? ($result['rf_r2'] ?? ($result['rf']['r2'] ?? null)));

                    $maeXgb  = $result['mae_xgboost_global']
                        ?? ($result['mae_xgb'] ?? ($result['xgb_mae'] ?? ($result['xgb']['mae'] ?? null)));
                    $rmseXgb = $result['rmse_xgboost_global']
                        ?? ($result['rmse_xgb'] ?? ($result['xgb_rmse'] ?? ($result['xgb']['rmse'] ?? null)));
                    $r2Xgb   = $result['r2_xgboost_global']
                        ?? ($result['r2_xgb'] ?? ($result['xgb_r2'] ?? ($result['xgb']['r2'] ?? null)));

                    $bestModel = $data['best_model'] ?? ($result['best_model'] ?? null);
                    if (!$bestModel && $maeRf !== null && $maeXgb !== null) {
                        $bestModel = ((float)$maeXgb <= (float)$maeRf) ? 'XGBoost' : 'Random Forest';
                    }

                    $riwayat->update([
                        'status'             => 'success',
                        'waktu_selesai'      => $waktuSelesai,
                        'durasi_detik'       => $durasiDetik,
                        'mae_rf'             => $maeRf,
                        'rmse_rf'            => $rmseRf,
                        'r2_rf'              => $r2Rf,
                        'mae_xgb'            => $maeXgb,
                        'rmse_xgb'           => $rmseXgb,
                        'r2_xgb'             => $r2Xgb,
                        'model_terbaik'      => $bestModel,
                        'parameters_payload' => $data['parameters'] ?? ($result['parameters'] ?? null),
                        'metrics_payload'    => $data,
                    ]);
                }

                // Lanjutkan ke job generate prediksi 7 hari ke depan
                GeneratePredictionJob::dispatch($this->riwayatId);
                return;
            }

            // status === 'failed' atau error lainnya
            Log::error('ML Engine FAILED: Training gagal.', ['response' => $data]);
            if ($riwayat) {
                $waktuSelesai = now();
                $riwayat->update([
                    'status'        => 'failed',
                    'waktu_selesai' => $waktuSelesai,
                    'durasi_detik'  => Carbon::parse($riwayat->waktu_mulai)->diffInSeconds($waktuSelesai),
                    'pesan_error'   => $data['message'] ?? ($data['error'] ?? 'Proses training gagal pada ML Engine'),
                    'metrics_payload' => $data,
                ]);
            }
        } catch (\Exception $e) {
            Log::error('ML Engine EXCEPTION saat cek status training: ' . $e->getMessage());
            if ($riwayat) {
                $waktuSelesai = now();
                $riwayat->update([
                    'status'        => 'failed',
                    'waktu_selesai' => $waktuSelesai,
                    'durasi_detik'  => Carbon::parse($riwayat->waktu_mulai)->diffInSeconds($waktuSelesai),
                    'pesan_error'   => $e->getMessage(),
                ]);
            }
        }
    }
}
