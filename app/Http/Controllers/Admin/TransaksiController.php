<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Website;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Services\TransaksiService;

class TransaksiController extends Controller
{
    protected $transaksiService;

    public function __construct(TransaksiService $transaksiService)
    {
        $this->transaksiService = $transaksiService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $awal = $request->input('awal', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $akhir = $request->input('akhir', Carbon::now()->endOfMonth()->format('Y-m-d'));

        $query = Transaksi::whereBetween('tanggal', [$awal, $akhir]);

        if ($request->filled('musim')) {
            $musim = $request->musim;
            if ($musim === 'weekend') {
                $query->where('is_weekend', 1);
            } elseif ($musim === 'libur_nasional') {
                $query->where('is_libur_nasional', 1);
            } elseif ($musim === 'ramadhan') {
                $query->where('is_ramadhan', 1);
            } elseif ($musim === 'idul_fitri') {
                $query->where('is_idul_fitri', 1);
            } elseif ($musim === 'idul_adha') {
                $query->where('is_idul_adha', 1);
            } elseif ($musim === 'tahun_baru') {
                $query->where('is_tahun_baru', 1);
            }
        }

        $transaksi = $query->latest()->get();

        return view('admin.transaksi.index', [
            'title' => 'Riwayat Transaksi',
            'active' => 'transaksi',
            'user' => Auth::user(),
            'transaksi' => $transaksi,
            'awal' => $awal,
            'akhir' => $akhir,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.transaksi.create', [
            'title' => 'Kasir / POS',
            'active' => 'transaksi',
            'user' => Auth::user(),
            'produk' => Produk::with('kategori')->get(),
            'kategori' => Kategori::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'produk' => 'required|array|min:1',
            'produk.*.id' => 'required|exists:produk,id',
            'produk.*.jumlah' => 'required|numeric|min:0.01',
            'bayar' => 'required|numeric|min:0',
            'kembalian' => 'required|numeric|min:0',
        ], [
            'tanggal.required' => 'Tanggal transaksi wajib diisi.',
            'produk.required' => 'Keranjang belanja tidak boleh kosong.',
            'produk.min' => 'Pilih minimal 1 produk.',
            'produk.*.jumlah.min' => 'Jumlah beli minimal 0.01.',
            'bayar.required' => 'Nominal bayar wajib diisi.',
            'kembalian.required' => 'Kembalian wajib dihitung.',
        ]);

        return DB::transaction(function () use ($request) {
            $total = 0;
            $keuntungan = 0;

            $produkItems = [];
            foreach ($request->produk as $item) {
                $p = Produk::findOrFail($item['id']);
                if ($p->stok < $item['jumlah']) {
                    return redirect()->back()
                        ->withInput()
                        ->withErrors(['produk' => "Stok produk '{$p->nama}' tidak mencukupi. Sisa stok: {$p->stok}."]);
                }

                $subtotal = $p->hargajual * $item['jumlah'];
                $total += $subtotal;
                $keuntungan += ($p->hargajual - $p->hargamodal) * $item['jumlah'];

                $produkItems[] = [
                    'produk' => $p,
                    'jumlah' => $item['jumlah'],
                    'subtotal' => $subtotal,
                ];
            }

            // Hitung variabel waktu untuk prediksi
            $date = Carbon::parse($request->tanggal);
            $hari = $this->getHariIndo($date->format('l'));
            $bulan = (int)$date->format('n');
            $tahun = (int)$date->format('Y');
            $is_weekend = $date->isWeekend() ? 1 : 0;

            // Generate Kode Transaksi unik: TRX-Ymd-XXXX
            $dateStr = $date->format('Y-m-d');
            $countToday = Transaksi::whereDate('tanggal', $dateStr)->count();
            $sequence = str_pad($countToday + 1, 4, '0', STR_PAD_LEFT);
            $kode_transaksi = 'TRX-' . $date->format('Ymd') . '-' . $sequence;

            // Simpan Transaksi Utama
            $transaksi = Transaksi::create([
                'kode_transaksi' => $kode_transaksi,
                'total' => $total,
                'keuntungan' => $keuntungan,
                'bayar' => $request->bayar,
                'kembalian' => $request->kembalian,
                'tanggal' => $request->tanggal,
                'hari' => $hari,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'is_weekend' => $is_weekend,
                'is_libur_nasional' => $request->has('is_libur_nasional') ? 1 : 0,
                'is_ramadhan' => $request->has('is_ramadhan') ? 1 : 0,
                'is_idul_fitri' => $request->has('is_idul_fitri') ? 1 : 0,
                'is_idul_adha' => $request->has('is_idul_adha') ? 1 : 0,
                'is_tahun_baru' => $request->has('is_tahun_baru') ? 1 : 0,
            ]);

            // Simpan Detail dan Potong Stok
            foreach ($produkItems as $item) {
                $p = $item['produk'];
                $jumlah = $item['jumlah'];

                TransaksiDetail::create([
                    'transaksi_id' => $transaksi->id,
                    'produk_id' => $p->id,
                    'hargamodal' => $p->hargamodal,
                    'hargajual' => $p->hargajual,
                    'jumlah' => $jumlah,
                    'subtotal' => $item['subtotal'],
                ]);

                $p->stok -= $jumlah;
                $p->save();
            }

            return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi berhasil disimpan.');
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $transaksi = Transaksi::with('detail.produk')->findOrFail($id);
        return view('admin.transaksi.show', [
            'title'     => 'Struk Transaksi',
            'active'    => 'transaksi',
            'user'      => Auth::user(),
            'transaksi' => $transaksi,
        ]);
    }


    public function print(string $id)
    {
        $transaksi = Transaksi::with('detail.produk')->findOrFail($id);
        $website   = Website::first();

        return view('admin.transaksi.print', [
            'transaksi' => $transaksi,
            'website'   => $website,
            'user'      => Auth::user(),
        ]);
    }


    public function printThermal(string $id)
    {
        $transaksi = Transaksi::with('detail.produk')->findOrFail($id);
        $website   = Website::first();

        return response()->json([
            'namaWebsite'    => $website->nama,
            'deskripsi'      => $website->deskripsi,
            'alamat'         => $website->alamat,
            'kodeTransaksi'  => $transaksi->kode_transaksi,
            'tanggal'        => $transaksi->tanggal->format('d F Y'),
            'hari'           => $transaksi->hari,
            'waktu'          => $transaksi->created_at->format('H:i:s'),
            'kasir'          => Auth::user()->name,
            'items'          => $transaksi->detail->map(fn($item) => [
                'nama'     => $item->produk?->nama ?? 'Produk Terhapus',
                'harga'    => $item->hargajual,
                'qty'      => $item->jumlah,
                'subtotal' => $item->subtotal,
            ]),
            'total'      => $transaksi->total,
            'bayar'      => $transaksi->bayar,
            'kembalian'  => $transaksi->kembalian,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $transaksi = Transaksi::with('detail.produk')->findOrFail($id);

        // Memetakan detail ke format array javascript cart agar mudah dimuat kembali di POS
        $cartItems = $transaksi->detail->map(function ($item) {
            return [
                'id' => $item->produk_id,
                'nama' => $item->produk ? $item->produk->nama : 'Produk Terhapus',
                'harga' => (float)$item->hargajual,
                'jumlah' => (float)$item->jumlah,
                // Stok di form edit adalah stok saat ini ditambah jumlah lama yang dibeli
                'stok' => (float)($item->produk ? $item->produk->stok + $item->jumlah : $item->jumlah),
                'foto' => $item->produk ? ($item->produk->foto ? asset('uploads/produk/' . $item->produk->foto) : '') : '',
            ];
        })->toArray();

        return view('admin.transaksi.edit', [
            'title' => 'Edit Transaksi',
            'active' => 'transaksi',
            'user' => Auth::user(),
            'transaksi' => $transaksi,
            'cartItems' => $cartItems,
            'produk' => Produk::with('kategori')->get(),
            'kategori' => Kategori::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $transaksi = Transaksi::with('detail.produk')->findOrFail($id);

        $request->validate([
            'tanggal' => 'required|date',
            'produk' => 'required|array|min:1',
            'produk.*.id' => 'required|exists:produk,id',
            'produk.*.jumlah' => 'required|numeric|min:0.01',
            'bayar' => 'required|numeric|min:0',
            'kembalian' => 'required|numeric|min:0',
        ], [
            'tanggal.required' => 'Tanggal transaksi wajib diisi.',
            'produk.required' => 'Keranjang belanja tidak boleh kosong.',
            'produk.min' => 'Pilih minimal 1 produk.',
            'produk.*.jumlah.min' => 'Jumlah beli minimal 0.01.',
            'bayar.required' => 'Nominal bayar wajib diisi.',
            'kembalian.required' => 'Kembalian wajib dihitung.',
        ]);

        return DB::transaction(function () use ($request, $transaksi) {
            // 1. Kembalikan stok produk lama terlebih dahulu
            foreach ($transaksi->detail as $detail) {
                if ($detail->produk) {
                    $detail->produk->stok += $detail->jumlah;
                    $detail->produk->save();
                }
            }

            // 2. Hapus detail transaksi lama
            $transaksi->detail()->delete();

            // 3. Proses keranjang baru
            $total = 0;
            $keuntungan = 0;
            $produkItems = [];

            foreach ($request->produk as $item) {
                $p = Produk::findOrFail($item['id']);
                if ($p->stok < $item['jumlah']) {
                    return redirect()->back()
                        ->withInput()
                        ->withErrors(['produk' => "Stok produk '{$p->nama}' tidak mencukupi setelah pembaruan. Sisa stok: {$p->stok}."]);
                }

                $subtotal = $p->hargajual * $item['jumlah'];
                $total += $subtotal;
                $keuntungan += ($p->hargajual - $p->hargamodal) * $item['jumlah'];

                $produkItems[] = [
                    'produk' => $p,
                    'jumlah' => $item['jumlah'],
                    'subtotal' => $subtotal,
                ];
            }

            // 4. Update data waktu
            $date = Carbon::parse($request->tanggal);
            $hari = $this->getHariIndo($date->format('l'));
            $bulan = (int)$date->format('n');
            $tahun = (int)$date->format('Y');
            $is_weekend = $date->isWeekend() ? 1 : 0;

            // 5. Update Transaksi Utama
            $transaksi->update([
                'total' => $total,
                'keuntungan' => $keuntungan,
                'bayar' => $request->bayar,
                'kembalian' => $request->kembalian,
                'tanggal' => $request->tanggal,
                'hari' => $hari,
                'bulan' => $bulan,
                'tahun' => $tahun,
                'is_weekend' => $is_weekend,
                'is_libur_nasional' => $request->has('is_libur_nasional') ? 1 : 0,
                'is_ramadhan' => $request->has('is_ramadhan') ? 1 : 0,
                'is_idul_fitri' => $request->has('is_idul_fitri') ? 1 : 0,
                'is_idul_adha' => $request->has('is_idul_adha') ? 1 : 0,
                'is_tahun_baru' => $request->has('is_tahun_baru') ? 1 : 0,
            ]);

            // 6. Simpan detail transaksi baru dan potong stok kembali
            foreach ($produkItems as $item) {
                $p = $item['produk'];
                $jumlah = $item['jumlah'];

                TransaksiDetail::create([
                    'transaksi_id' => $transaksi->id,
                    'produk_id' => $p->id,
                    'hargamodal' => $p->hargamodal,
                    'hargajual' => $p->hargajual,
                    'jumlah' => $jumlah,
                    'subtotal' => $item['subtotal'],
                ]);

                $p->stok -= $jumlah;
                $p->save();
            }

            return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi berhasil diperbarui.');
        });
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $transaksi = Transaksi::with('detail.produk')->findOrFail($id);

        return DB::transaction(function () use ($transaksi) {
            foreach ($transaksi->detail as $detail) {
                if ($detail->produk) {
                    $detail->produk->stok += $detail->jumlah;
                    $detail->produk->save();
                }
            }

            $transaksi->detail()->delete();
            $transaksi->delete();

            return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi berhasil dihapus dan stok produk dipulihkan.');
        });
    }

    private function getHariIndo(string $englishDay): string
    {
        $days = [
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        ];
        return $days[$englishDay] ?? $englishDay;
    }

    public function exportExcel()
    {
        return $this->transaksiService->exportExcel();
    }

    public function downloadTemplate()
    {
        return $this->transaksiService->downloadTemplate();
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls|max:5120'
        ], [
            'file_excel.required' => 'File Excel wajib diunggah.',
            'file_excel.mimes' => 'Format file harus berupa .xlsx atau .xls',
            'file_excel.max' => 'Ukuran file maksimal 5MB.'
        ]);

        try {
            $this->transaksiService->importExcel($request->file('file_excel')->getRealPath());
            return redirect()->route('admin.transaksi.index')->with('success', 'Data transaksi berhasil diimport.');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
