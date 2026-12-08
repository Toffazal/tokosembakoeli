<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\PrediksiPenjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ringkasan Statistik Bisnis Harian/Total
        $totalProduk    = Produk::count();
        $totalTransaksi = Transaksi::count();
        $totalOmset     = Transaksi::sum('total');
        $totalProfit    = Transaksi::sum('keuntungan');

        // 2. Produk Kritis (Stok <= Stok Minimal / Reorder Point)
        $stokKritis = Produk::with('kategori')
            ->whereColumn('stok', '<=', 'stok_minimal')
            ->orderBy('stok', 'asc')
            ->get();

        // 3. Rekomendasi Stok Berdasarkan Prediksi AI Terdekat
        // Mengambil produk yang estimasi penjualannya melebihi stok saat ini
        $prediksiTerbaru = PrediksiPenjualan::with('produk')
            ->whereDate('tanggal_prediksi', '>=', now())
            ->orderBy('tanggal_prediksi', 'asc')
            ->get()
            ->groupBy('produk_id');

        $rekomendasiRestock = collect();
        foreach ($prediksiTerbaru as $produkId => $items) {
            $item = $items->first(); // Ambil prediksi tanggal terdekat
            $avgPrediksi = ($item->prediksi_rf + $item->prediksi_xgb) / 2;

            if ($item->produk && $avgPrediksi > $item->produk->stok) {
                $rekomendasiRestock->push([
                    'produk'           => $item->produk,
                    'tanggal_prediksi' => $item->tanggal_prediksi,
                    'stok_sekarang'    => $item->produk->stok,
                    'estimasi_kebutuhan' => ceil($avgPrediksi),
                    'kekurangan'       => ceil($avgPrediksi - $item->produk->stok),
                ]);
            }
        }

        // 4. Data Chart Agregasi Total Prediksi Penjualan Seluruh Produk / Per Produk Per Tanggal
        $produks            = Produk::orderBy('nama', 'asc')->get();
        $selectedProdukId   = $request->input('produk_id');
        $selectedProduk     = $selectedProdukId ? $produks->firstWhere('id', (int) $selectedProdukId) : null;

        $latestPrediksiDate = PrediksiPenjualan::max('tanggal_prediksi');
        $chartAgregasiQuery = PrediksiPenjualan::select(
            'tanggal_prediksi',
            DB::raw('SUM(prediksi_rf) as total_rf'),
            DB::raw('SUM(prediksi_xgb) as total_xgb')
        );

        if ($selectedProduk) {
            $chartAgregasiQuery->where('produk_id', $selectedProduk->id);
        }

        if ($latestPrediksiDate) {
            $startDate = \Carbon\Carbon::parse($latestPrediksiDate)->subDays(13);
            $chartAgregasiQuery->whereDate('tanggal_prediksi', '>=', $startDate);
        }

        $chartAgregasi = $chartAgregasiQuery->groupBy('tanggal_prediksi')
            ->orderBy('tanggal_prediksi', 'asc')
            ->get();

        $chartLabels = $chartAgregasi->map(fn($item) => $item->tanggal_prediksi->format('d M Y'))->toArray();
        $chartDataRF = $chartAgregasi->map(fn($item) => round($item->total_rf, 1))->toArray();
        $chartDataXGB = $chartAgregasi->map(fn($item) => round($item->total_xgb, 1))->toArray();

        // 5. Kesehatan Stok (Doughnut Chart)
        $stokAmanCount   = Produk::whereColumn('stok', '>', 'stok_minimal')->where('stok', '>', 0)->count();
        $stokKritisCount = Produk::whereColumn('stok', '<=', 'stok_minimal')->where('stok', '>', 0)->count();
        $stokHabisCount  = Produk::where('stok', '<=', 0)->count();

        // 6. Kontribusi Penjualan per Kategori (Pie Chart)
        $salesByCategory = DB::table('transaksi_detail')
            ->join('produk', 'transaksi_detail.produk_id', '=', 'produk.id')
            ->join('kategori', 'produk.kategori_id', '=', 'kategori.id')
            ->select('kategori.nama as nama_kategori', DB::raw('SUM(transaksi_detail.subtotal) as total_sales'))
            ->groupBy('kategori.id', 'kategori.nama')
            ->orderBy('total_sales', 'desc')
            ->get();

        $catLabels = $salesByCategory->pluck('nama_kategori')->toArray();
        $catData   = $salesByCategory->map(fn($item) => (float)$item->total_sales)->toArray();

        return view('admin.dashboard', [
            'title'              => 'Dashboard Admin',
            'active'             => 'dashboard',
            'user'               => Auth::user(),
            'totalProduk'        => $totalProduk,
            'totalTransaksi'     => $totalTransaksi,
            'totalOmset'         => $totalOmset,
            'totalProfit'        => $totalProfit,
            'stokKritis'         => $stokKritis,
            'rekomendasiRestock' => $rekomendasiRestock,
            'chartLabels'        => $chartLabels,
            'chartDataRF'        => $chartDataRF,
            'chartDataXGB'       => $chartDataXGB,
            'stokAmanCount'      => $stokAmanCount,
            'stokKritisCount'    => $stokKritisCount,
            'stokHabisCount'     => $stokHabisCount,
            'catLabels'          => $catLabels,
            'catData'            => $catData,
            'produks'            => $produks,
            'selectedProdukId'   => $selectedProduk ? $selectedProduk->id : '',
            'selectedProduk'     => $selectedProduk,
        ]);
    }
}
