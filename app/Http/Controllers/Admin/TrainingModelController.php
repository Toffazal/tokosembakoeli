<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\TrainModelJob;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\PrediksiPenjualan;
use App\Models\RiwayatTraining;
use App\Models\Website;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class TrainingModelController extends Controller
{
    /**
     * Menampilkan halaman Training Model Machine Learning.
     */
    public function index()
    {
        $website = Website::first();

        // 1. Data Ringkasan Dataset & Model
        $totalTransaksi       = Transaksi::count();
        $totalDetailTransaksi = DB::table('transaksi_detail')->count();
        $totalProduk          = Produk::count();
        $totalPrediksi        = PrediksiPenjualan::count();
        $latestUpdate         = PrediksiPenjualan::max('updated_at');

        // 2. Metrik Evaluasi Model (Rata-rata Mean Absolute Error)
        $avgMaeRf  = PrediksiPenjualan::whereNotNull('mae_rf')->avg('mae_rf');
        $avgMaeXgb = PrediksiPenjualan::whereNotNull('mae_xgb')->avg('mae_xgb');

        // 3. Pengecekan Status Koneksi Server Python ML Engine
        $apiStatus = [
            'connected' => false,
            'status'    => 'offline',
            'message'   => 'Tidak dapat terhubung ke Engine ML Python',
            'url'       => $website->api ?? null,
        ];

        if ($website && !empty($website->api)) {
            try {
                $baseUrl  = rtrim($website->api, '/');
                $response = Http::timeout(2)->get("{$baseUrl}/api/train/status");

                if ($response->successful()) {
                    $json = $response->json();
                    $apiStatus['connected'] = true;
                    $apiStatus['status']    = $json['status'] ?? 'ready';
                    $apiStatus['message']   = $json['message'] ?? 'Engine Machine Learning Aktif';
                }
            } catch (\Exception $e) {
                $apiStatus['message'] = 'Koneksi ke service ML gagal/timeout: ' . $e->getMessage();
            }
        }

        // 4. Status Training Aktif & Cooldown 10 Menit
        $latestTraining = RiwayatTraining::with('user')->latest('id')->first();
        $isRunning      = $latestTraining && $latestTraining->status === 'running';

        $cooldownRemaining = 0;
        $lastCompleted     = RiwayatTraining::where('status', '!=', 'failed')->latest('waktu_mulai')->first();
        if ($lastCompleted) {
            $diffSec = $lastCompleted->waktu_mulai->diffInSeconds(now());
            if ($diffSec < 600) {
                $cooldownRemaining = 600 - $diffSec;
            }
        }

        // 5. Data Riwayat Sesi Training
        $riwayatTrainingList = RiwayatTraining::with('user')
            ->latest('id')
            ->paginate(10, ['*'], 'page_riwayat');

        // 6. Data Sampel / Riwayat Prediksi Terbaru
        $prediksiList = PrediksiPenjualan::with('produk')
            ->orderBy('tanggal_prediksi', 'asc')
            ->orderBy('produk_id', 'asc')
            ->paginate(15, ['*'], 'page_prediksi');

        // 7. Ringkasan Dataset Penelitian, Analisis Faktor Kalender & Analitik ML
        $datasetStats  = $this->getDatasetStats();
        $calendarStats = $this->getCalendarFactorStats();
        $mlAnalytics   = $this->extractMetricsAnalytics($latestTraining);

        return view('admin.training.index', [
            'title'                => 'Training Model AI (Random Forest & XGBoost)',
            'active'               => 'training',
            'user'                 => Auth::user(),
            'website'              => $website,
            'totalTransaksi'       => $totalTransaksi,
            'totalDetailTransaksi' => $totalDetailTransaksi,
            'totalProduk'          => $totalProduk,
            'totalPrediksi'        => $totalPrediksi,
            'latestUpdate'         => $latestUpdate ? Carbon::parse($latestUpdate)->translatedFormat('d F Y H:i') : '-',
            'avgMaeRf'             => $avgMaeRf ? round($avgMaeRf, 3) : 0,
            'avgMaeXgb'            => $avgMaeXgb ? round($avgMaeXgb, 3) : 0,
            'apiStatus'            => $apiStatus,
            'latestTraining'       => $latestTraining,
            'isRunning'            => $isRunning,
            'cooldownRemaining'    => $cooldownRemaining,
            'riwayatTrainingList'  => $riwayatTrainingList,
            'prediksiList'         => $prediksiList,
            'datasetStats'         => $datasetStats,
            'calendarStats'        => $calendarStats,
            'mlAnalytics'          => $mlAnalytics,
        ]);
    }

    /**
     * Memulai proses Training Model secara Manual via AJAX.
     */
    public function runManualTraining(Request $request)
    {
        $website = Website::first();
        if (!$website || empty($website->api)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'URL API Machine Learning belum diatur di Pengaturan Website.',
            ], 422);
        }

        // 1. Cek jika ada proses training yang sedang berjalan
        $running = RiwayatTraining::where('status', 'running')->first();
        if ($running) {
            return response()->json([
                'status'  => 'running',
                'message' => 'Proses training model sedang berjalan. Mohon tunggu hingga selesai.',
            ], 422);
        }

        // 2. Validasi Cooldown 10 Menit dari training sebelumnya
        $lastTraining = RiwayatTraining::where('status', '!=', 'failed')->latest('waktu_mulai')->first();
        if ($lastTraining) {
            $diffSeconds = $lastTraining->waktu_mulai->diffInSeconds(now());
            if ($diffSeconds < 600) {
                $remainingSeconds = 600 - $diffSeconds;
                $remainingMinutes = ceil($remainingSeconds / 60);

                return response()->json([
                    'status'            => 'cooldown',
                    'remaining_seconds' => $remainingSeconds,
                    'message'           => "Training baru saja dilakukan. Harap tunggu {$remainingMinutes} menit lagi sebelum menjalankan training berikutnya (cooldown 10 menit).",
                ], 422);
            }
        }

        // 3. Jalankan TrainModelJob secara langsung (hanya trigger POST /api/train async ~0.3s)
        //    agar record riwayat_training langsung terbuat meski queue worker belum berjalan.
        try {
            TrainModelJob::dispatchSync('manual', Auth::id());

            return response()->json([
                'status'  => 'success',
                'message' => 'Proses training model telah berhasil dipicu dan mulai dijalankan.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal memicu job training: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mengecek status training terkini untuk terminal real-time polling.
     */
    public function checkStatus()
    {
        $latest = RiwayatTraining::with('user')->latest('id')->first();
        $isRunning = $latest && $latest->status === 'running';

        // Hitung sisa cooldown 10 menit
        $cooldownRemaining = 0;
        $lastFinished = RiwayatTraining::where('status', '!=', 'failed')->latest('waktu_mulai')->first();
        if ($lastFinished) {
            $diffSeconds = $lastFinished->waktu_mulai->diffInSeconds(now());
            if ($diffSeconds < 600) {
                $cooldownRemaining = 600 - $diffSeconds;
            }
        }

        $mlAnalytics = $this->extractMetricsAnalytics($latest);

        return response()->json([
            'is_running'         => $isRunning,
            'cooldown_remaining' => $cooldownRemaining,
            'latest_training'    => $latest ? [
                'id'             => $latest->id,
                'kode'           => $latest->kode_training,
                'status'         => $latest->status,
                'tipe_pemicu'    => $latest->tipe_pemicu,
                'user_name'      => $latest->user ? $latest->user->name : ($latest->tipe_pemicu === 'otomatis' ? 'Sistem Cron' : 'Admin'),
                'waktu_mulai'    => $latest->waktu_mulai ? $latest->waktu_mulai->translatedFormat('d M Y H:i:s') : '-',
                'waktu_selesai'  => $latest->waktu_selesai ? $latest->waktu_selesai->translatedFormat('d M Y H:i:s') : '-',
                'durasi_detik'   => $latest->durasi_detik !== null ? $latest->durasi_detik . 's' : '-',
                'total_transaksi'=> number_format($latest->total_transaksi),
                'total_produk'   => number_format($latest->total_produk),
                'mae_rf'         => $latest->mae_rf !== null ? number_format($latest->mae_rf, 4) : '-',
                'mae_xgb'        => $latest->mae_xgb !== null ? number_format($latest->mae_xgb, 4) : '-',
                'model_terbaik'  => $latest->model_terbaik ?? '-',
                'pesan_error'    => $latest->pesan_error,
                'ml_analytics'   => $mlAnalytics,
            ] : null,
        ]);
    }

    /**
     * Ringkasan dataset historis untuk keperluan laporan & sidang.
     */
    private function getDatasetStats(): array
    {
        $minDate = Transaksi::min('tanggal');
        $maxDate = Transaksi::max('tanggal');
        $rentangHari = ($minDate && $maxDate)
            ? Carbon::parse($minDate)->diffInDays(Carbon::parse($maxDate)) + 1
            : 0;

        $daftarKategori = Kategori::orderBy('nama')->pluck('nama')->toArray();
        $contohProduk   = Produk::orderBy('id')->limit(6)->pluck('nama')->toArray();
        $totalItem      = (float) DB::table('transaksi_detail')->sum('jumlah');

        return [
            'tanggal_awal'    => $minDate ? Carbon::parse($minDate)->translatedFormat('d M Y') : '-',
            'tanggal_akhir'   => $maxDate ? Carbon::parse($maxDate)->translatedFormat('d M Y') : '-',
            'rentang_hari'    => $rentangHari,
            'total_transaksi' => Transaksi::count(),
            'total_item'      => $totalItem,
            'total_produk'    => Produk::count(),
            'total_kategori'  => count($daftarKategori),
            'daftar_kategori' => $daftarKategori,
            'contoh_produk'   => $contohProduk,
        ];
    }

    /**
     * Analisis rata-rata penjualan berdasarkan faktor kalender (Akhir Pekan, Gajian, Hari Besar).
     */
    private function getCalendarFactorStats(): array
    {
        $calcAvg = function ($query) {
            $count = (clone $query)->count();
            $avgTotal = $count > 0 ? (float) (clone $query)->avg('total') : 0;
            return ['jumlah_transaksi' => $count, 'rata_omset' => round($avgTotal, 0)];
        };

        $weekend    = $calcAvg(Transaksi::where('is_weekend', 1));
        $weekday    = $calcAvg(Transaksi::where('is_weekend', 0));
        $gajian     = $calcAvg(Transaksi::whereRaw('(DAY(tanggal) >= 25 OR DAY(tanggal) <= 5)'));
        $nonGajian  = $calcAvg(Transaksi::whereRaw('(DAY(tanggal) > 5 AND DAY(tanggal) < 25)'));
        $hariBesar  = $calcAvg(Transaksi::where(function ($q) {
            $q->where('is_libur_nasional', 1)
                ->orWhere('is_ramadhan', 1)
                ->orWhere('is_idul_fitri', 1)
                ->orWhere('is_idul_adha', 1)
                ->orWhere('is_tahun_baru', 1);
        }));
        $hariBiasa  = $calcAvg(Transaksi::where('is_libur_nasional', 0)
            ->where('is_ramadhan', 0)
            ->where('is_idul_fitri', 0)
            ->where('is_idul_adha', 0)
            ->where('is_tahun_baru', 0));

        return [
            'weekend'    => $weekend,
            'weekday'    => $weekday,
            'gajian'     => $gajian,
            'non_gajian' => $nonGajian,
            'hari_besar' => $hariBesar,
            'hari_biasa' => $hariBiasa,
        ];
    }

    /**
     * Mengekstrak split_info, training_time, dan feature_importance dari payload training terakhir
     * atau fallback ke models/metrics.json pada Python API.
     */
    private function extractMetricsAnalytics(?RiwayatTraining $latest): array
    {
        $payload = $latest?->metrics_payload ?? [];
        $result  = is_array($payload) ? ($payload['result'] ?? $payload) : [];

        $splitInfo         = $result['split_info'] ?? ($payload['split_info'] ?? null);
        $trainingTime      = $result['training_time'] ?? ($payload['training_time'] ?? null);
        $featureImportance = $result['feature_importance'] ?? ($payload['feature_importance'] ?? null);

        // Fallback baca langsung metrics.json jika riwayat belum menyimpan key baru
        if (!$featureImportance || !$splitInfo || !$trainingTime) {
            $localMetricsPath = base_path('../tokosembakoeli_api/models/metrics.json');
            if (file_exists($localMetricsPath)) {
                $json = json_decode(file_get_contents($localMetricsPath), true);
                if (is_array($json)) {
                    $splitInfo         = $splitInfo ?? ($json['split_info'] ?? null);
                    $trainingTime      = $trainingTime ?? ($json['training_time'] ?? null);
                    $featureImportance = $featureImportance ?? ($json['feature_importance'] ?? null);
                }
            }
        }

        return [
            'split_info'         => $splitInfo,
            'training_time'      => $trainingTime,
            'feature_importance' => $featureImportance ?? [],
        ];
    }
}
