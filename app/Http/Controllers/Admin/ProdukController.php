<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\RiwayatStok;
use App\Services\ProdukService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{
    protected $produkService;

    public function __construct(ProdukService $produkService)
    {
        $this->produkService = $produkService;
    }

    /**
     * Download Excel template for product import.
     */
    public function downloadTemplate()
    {
        return $this->produkService->downloadTemplate();
    }

    /**
     * Export products to Excel file.
     */
    public function exportExcel()
    {
        return $this->produkService->exportExcel();
    }

    /**
     * Import products from Excel file.
     */
    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:5120',
        ], [
            'file.required' => 'File Excel wajib diunggah.',
            'file.mimes'    => 'Format file harus berupa Excel (.xlsx, .xls, .csv).',
            'file.max'      => 'Ukuran file maksimal 5MB.',
        ]);

        try {
            $result = $this->produkService->importExcel($request->file('file')->getRealPath());

            $msg = "Import produk berhasil! {$result['created']} produk baru ditambahkan, {$result['updated']} produk diperbarui.";
            return redirect()->route('admin.produk.index')->with('success', $msg);
        } catch (\Exception $e) {
            return redirect()->route('admin.produk.index')->with('error', 'Gagal mengimpor data produk: ' . $e->getMessage());
        }
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.produk.index', [
            'title' => 'Daftar Produk',
            'active' => 'produk',
            'user' => Auth::user(),
            'produk' => Produk::with('kategori')->orderByRaw('(stok <= stok_minimal) DESC')->latest()->get(),
            'kategori' => Kategori::all(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.produk.create', [
            'title' => 'Tambah Produk',
            'active' => 'produk',
            'user' => Auth::user(),
            'kategori' => Kategori::all(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255|unique:produk,nama',
            'kategori_id' => 'nullable|exists:kategori,id',
            'deskripsi' => 'nullable|string',
            'hargamodal' => 'required|numeric|min:0',
            'hargajual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimal' => 'required|integer|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ], [
            'nama.required' => 'Nama produk wajib diisi.',
            'nama.unique' => 'Nama produk sudah digunakan.',
            'kategori_id.exists' => 'Kategori tidak valid.',
            'hargamodal.required' => 'Harga modal wajib diisi.',
            'hargamodal.numeric' => 'Harga modal harus berupa angka.',
            'hargamodal.min' => 'Harga modal tidak boleh negatif.',
            'hargajual.required' => 'Harga jual wajib diisi.',
            'hargajual.numeric' => 'Harga jual harus berupa angka.',
            'hargajual.min' => 'Harga jual tidak boleh negatif.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.integer' => 'Stok harus berupa bilangan bulat.',
            'stok.min' => 'Stok tidak boleh negatif.',
            'stok_minimal.required' => 'Stok minimal wajib diisi.',
            'stok_minimal.integer' => 'Stok minimal harus berupa bilangan bulat.',
            'stok_minimal.min' => 'Stok minimal tidak boleh negatif.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format gambar harus jpeg, png, jpg, gif, atau webp.',
            'foto.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $input = $request->except('foto');

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('uploads/produk');

            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            $file->move($destinationPath, $fileName);
            $input['foto'] = $fileName;
        }

        Produk::create($input);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $produk = Produk::with(['kategori', 'prediksiPenjualan' => function ($query) {
            $query->orderBy('tanggal_prediksi', 'desc')->limit(14);
        }, 'riwayatStok' => function ($query) {
            $query->latest()->limit(50);
        }])->findOrFail($id);

        $prediksi = $produk->prediksiPenjualan;

        $chartLabels = $prediksi->map(fn($item) => $item->tanggal_prediksi->format('d M Y'))->toArray();
        $dataRF      = $prediksi->pluck('prediksi_rf')->toArray();
        $dataXGB     = $prediksi->pluck('prediksi_xgb')->toArray();

        // Ambil MAE terbaru dari data prediksi terakhir (jika ada)
        $latestPrediksi = $prediksi->last();
        $maeRF  = $latestPrediksi ? $latestPrediksi->mae_rf : 0;
        $maeXGB = $latestPrediksi ? $latestPrediksi->mae_xgb : 0;

        return view('admin.produk.show', [
            'title'          => 'Detail Produk',
            'active'         => 'produk',
            'user'           => Auth::user(),
            'produk'         => $produk,
            'chartLabels'    => $chartLabels,
            'dataRF'         => $dataRF,
            'dataXGB'        => $dataXGB,
            'maeRF'          => $maeRF,
            'maeXGB'         => $maeXGB,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $produk = Produk::findOrFail($id);
        return view('admin.produk.edit', [
            'title' => 'Edit Produk',
            'active' => 'produk',
            'user' => Auth::user(),
            'produk' => $produk,
            'kategori' => Kategori::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $produk = Produk::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255|unique:produk,nama,' . $id,
            'kategori_id' => 'nullable|exists:kategori,id',
            'deskripsi' => 'nullable|string',
            'hargamodal' => 'required|numeric|min:0',
            'hargajual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimal' => 'required|integer|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ], [
            'nama.required' => 'Nama produk wajib diisi.',
            'nama.unique' => 'Nama produk sudah digunakan.',
            'kategori_id.exists' => 'Kategori tidak valid.',
            'hargamodal.required' => 'Harga modal wajib diisi.',
            'hargamodal.numeric' => 'Harga modal harus berupa angka.',
            'hargamodal.min' => 'Harga modal tidak boleh negatif.',
            'hargajual.required' => 'Harga jual wajib diisi.',
            'hargajual.numeric' => 'Harga jual harus berupa angka.',
            'hargajual.min' => 'Harga jual tidak boleh negatif.',
            'stok.required' => 'Stok wajib diisi.',
            'stok.integer' => 'Stok harus berupa bilangan bulat.',
            'stok.min' => 'Stok tidak boleh negatif.',
            'stok_minimal.required' => 'Stok minimal wajib diisi.',
            'stok_minimal.integer' => 'Stok minimal harus berupa bilangan bulat.',
            'stok_minimal.min' => 'Stok minimal tidak boleh negatif.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Format gambar harus jpeg, png, jpg, gif, atau webp.',
            'foto.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        $input = $request->except('foto');

        if ($request->hasFile('foto')) {
            $oldFilePath = public_path('uploads/produk/' . $produk->foto);
            if ($produk->foto && File::exists($oldFilePath)) {
                File::delete($oldFilePath);
            }

            $file = $request->file('foto');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('uploads/produk');

            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            $file->move($destinationPath, $fileName);
            $input['foto'] = $fileName;
        }

        $produk->update($input);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $produk = Produk::findOrFail($id);

        $filePath = public_path('uploads/produk/' . $produk->foto);
        if ($produk->foto && File::exists($filePath)) {
            File::delete($filePath);
        }

        $produk->delete();

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function tambahStok(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produk,id',
            'jumlah' => 'required|numeric|min:0.01',
        ], [
            'produk_id.required' => 'Produk wajib dipilih.',
            'produk_id.exists' => 'Produk tidak valid.',
            'jumlah.required' => 'Jumlah penambahan wajib diisi.',
            'jumlah.numeric' => 'Jumlah harus berupa angka desimal.',
            'jumlah.min' => 'Jumlah minimal penambahan adalah 0.01.',
        ]);

        $produk = Produk::findOrFail($request->produk_id);
        $stokSebelum = $produk->stok;

        DB::transaction(function () use ($produk, $request, $stokSebelum) {
            $produk->stok += (float)$request->jumlah;
            $produk->save();

            RiwayatStok::create([
                'produk_id' => $produk->id,
                'stok_sebelum' => $stokSebelum,
                'jumlah_penambahan' => (float)$request->jumlah,
                'stok_sesudah' => $produk->stok,
            ]);
        });

        return redirect()->route('admin.produk.index')->with('success', 'Stok produk berhasil ditambahkan.');
    }
}
