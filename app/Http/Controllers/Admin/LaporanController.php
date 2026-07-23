<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\PrediksiPenjualan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Display daily sales recap report.
     */
    public function index(Request $request)
    {
        $awal = $request->input('awal', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $akhir = $request->input('akhir', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // Group transactions by date
        $rekapPenjualan = Transaksi::select(
                DB::raw('DATE(tanggal) as tgl'),
                DB::raw('COUNT(id) as total_transaksi'),
                DB::raw('SUM(total) as total_omset'),
                DB::raw('SUM(keuntungan) as total_keuntungan')
            )
            ->whereBetween('tanggal', [$awal, $akhir])
            ->groupBy(DB::raw('DATE(tanggal)'))
            ->orderBy('tgl', 'desc')
            ->get();

        // Calculate total items sold per date
        $itemsSoldPerDate = TransaksiDetail::join('transaksi', 'transaksi_detail.transaksi_id', '=', 'transaksi.id')
            ->select(DB::raw('DATE(transaksi.tanggal) as tgl'), DB::raw('SUM(transaksi_detail.jumlah) as total_items'))
            ->whereBetween('transaksi.tanggal', [$awal, $akhir])
            ->groupBy(DB::raw('DATE(transaksi.tanggal)'))
            ->pluck('total_items', 'tgl');

        // Attach total_items and Indonesian day to each row
        $daysMap = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        ];

        $rekapPenjualan->transform(function ($item) use ($itemsSoldPerDate, $daysMap) {
            $item->total_items = (float)($itemsSoldPerDate[$item->tgl] ?? 0);
            $cDate = Carbon::parse($item->tgl);
            $item->nama_hari = $daysMap[$cDate->format('l')] ?? $cDate->format('l');
            return $item;
        });

        // Totals for overall recap cards
        $totalPendapatan = $rekapPenjualan->sum('total_omset');
        $totalKeuntungan = $rekapPenjualan->sum('total_keuntungan');
        $totalBarangTerjual = $rekapPenjualan->sum('total_items');
        $totalTransaksiCount = $rekapPenjualan->sum('total_transaksi');

        return view('admin.laporan.index', [
            'title' => 'Laporan Rekap Penjualan Harian',
            'active' => 'laporan',
            'user' => Auth::user(),
            'rekapPenjualan' => $rekapPenjualan,
            'totalPendapatan' => $totalPendapatan,
            'totalKeuntungan' => $totalKeuntungan,
            'totalBarangTerjual' => $totalBarangTerjual,
            'totalTransaksiCount' => $totalTransaksiCount,
            'awal' => $awal,
            'akhir' => $akhir,
        ]);
    }

    /**
     * Display detailed report for a specific date with ML analytics.
     */
    public function show($tanggal)
    {
        $dateObj = Carbon::parse($tanggal);

        // 1. Transactions on that date
        $transaksi = Transaksi::with('detail.produk')
            ->whereDate('tanggal', $tanggal)
            ->orderBy('id', 'desc')
            ->get();

        if ($transaksi->isEmpty()) {
            return redirect()->route('admin.laporan.index')->withErrors(['error' => 'Data laporan untuk tanggal ' . $dateObj->format('d M Y') . ' tidak ditemukan.']);
        }

        // Summary metrics for the day
        $totalOmset = $transaksi->sum('total');
        $totalKeuntungan = $transaksi->sum('keuntungan');
        $totalTransaksi = $transaksi->count();

        // 2. Product breakdown for that date
        $produkTerjual = TransaksiDetail::join('transaksi', 'transaksi_detail.transaksi_id', '=', 'transaksi.id')
            ->join('produk', 'transaksi_detail.produk_id', '=', 'produk.id')
            ->leftJoin('kategori', 'produk.kategori_id', '=', 'kategori.id')
            ->select(
                'produk.id as produk_id',
                'produk.nama as produk_nama',
                'kategori.nama as kategori_nama',
                DB::raw('SUM(transaksi_detail.jumlah) as total_qty'),
                DB::raw('SUM(transaksi_detail.subtotal) as total_subtotal'),
                DB::raw('SUM((transaksi_detail.hargajual - transaksi_detail.hargamodal) * transaksi_detail.jumlah) as total_keuntungan')
            )
            ->whereDate('transaksi.tanggal', $tanggal)
            ->groupBy('produk.id', 'produk.nama', 'kategori.nama')
            ->orderBy('total_qty', 'desc')
            ->get();

        $totalItemsSold = $produkTerjual->sum('total_qty');

        // 3. Category distribution for pie chart
        $categoryDistribution = TransaksiDetail::join('transaksi', 'transaksi_detail.transaksi_id', '=', 'transaksi.id')
            ->join('produk', 'transaksi_detail.produk_id', '=', 'produk.id')
            ->leftJoin('kategori', 'produk.kategori_id', '=', 'kategori.id')
            ->select(
                DB::raw('COALESCE(kategori.nama, "Tanpa Kategori") as cat_name'),
                DB::raw('SUM(transaksi_detail.subtotal) as cat_sales')
            )
            ->whereDate('transaksi.tanggal', $tanggal)
            ->groupBy('cat_name')
            ->get();

        $chartCatLabels = $categoryDistribution->pluck('cat_name')->toArray();
        $chartCatData = $categoryDistribution->map(fn($item) => (float)$item->cat_sales)->toArray();

        // 4. ML Machine Learning prediction data for this date
        $prediksiMl = PrediksiPenjualan::with('produk')
            ->whereDate('tanggal_prediksi', $tanggal)
            ->get();

        $prediksiRfTotal = $prediksiMl->sum('prediksi_rf');
        $prediksiXgbTotal = $prediksiMl->sum('prediksi_xgb');
        $avgPrediksiTotal = ($prediksiRfTotal + $prediksiXgbTotal) / 2;

        // Calculate accuracy / error metrics if ML prediction exists
        $selisihUnit = $totalItemsSold - $avgPrediksiTotal;
        $akurasiPersen = $avgPrediksiTotal > 0 ? max(0, 100 - (abs($selisihUnit) / $avgPrediksiTotal * 100)) : 100;

        $daysMap = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        ];
        $namaHari = $daysMap[$dateObj->format('l')] ?? $dateObj->format('l');

        return view('admin.laporan.show', [
            'title' => 'Detail Laporan Penjualan (' . $namaHari . ', ' . $dateObj->format('d M Y') . ')',
            'active' => 'laporan',
            'user' => Auth::user(),
            'tanggal' => $tanggal,
            'dateObj' => $dateObj,
            'namaHari' => $namaHari,
            'transaksi' => $transaksi,
            'totalOmset' => $totalOmset,
            'totalKeuntungan' => $totalKeuntungan,
            'totalTransaksi' => $totalTransaksi,
            'totalItemsSold' => $totalItemsSold,
            'produkTerjual' => $produkTerjual,
            'chartCatLabels' => $chartCatLabels,
            'chartCatData' => $chartCatData,
            'prediksiMl' => $prediksiMl,
            'prediksiRfTotal' => round($prediksiRfTotal, 1),
            'prediksiXgbTotal' => round($prediksiXgbTotal, 1),
            'avgPrediksiTotal' => round($avgPrediksiTotal, 1),
            'selisihUnit' => round($selisihUnit, 1),
            'akurasiPersen' => round($akurasiPersen, 1),
        ]);
    }
}
