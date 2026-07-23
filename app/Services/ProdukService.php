<?php

namespace App\Services;

use App\Models\Produk;
use App\Models\Kategori;
use App\Models\RiwayatStok;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ProdukService
{
    /**
     * Download Excel template for product import.
     */
    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Import Produk');

        // Headers based on Produk Model
        $headers = [
            'Nama Kategori',
            'Nama Produk',
            'Deskripsi',
            'Harga Modal',
            'Harga Jual',
            'Stok',
            'Stok Minimal'
        ];

        foreach ($headers as $colIndex => $header) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex + 1);
            $sheet->setCellValue($colLetter . '1', $header);
            $sheet->getStyle($colLetter . '1')->getFont()->setBold(true);
            $sheet->getStyle($colLetter . '1')->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFFF00'); // Yellow header
            $sheet->getStyle($colLetter . '1')->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        // Add sample rows from existing products or default examples
        $sampleProducts = Produk::with('kategori')->take(3)->get();

        $row = 2;
        if ($sampleProducts->count() > 0) {
            foreach ($sampleProducts as $p) {
                $sheet->setCellValue('A' . $row, $p->kategori ? $p->kategori->nama : 'Bumbu & Rempah');
                $sheet->setCellValue('B' . $row, $p->nama);
                $sheet->setCellValue('C' . $row, $p->deskripsi ?? 'Deskripsi contoh produk');
                $sheet->setCellValue('D' . $row, $p->hargamodal);
                $sheet->setCellValue('E' . $row, $p->hargajual);
                $sheet->setCellValue('F' . $row, $p->stok);
                $sheet->setCellValue('G' . $row, $p->stok_minimal);
                $row++;
            }
        } else {
            // Default sample rows if DB is empty
            $samples = [
                ['Minyak & Gula', 'Minyak Goreng 1L', 'Minyak goreng kemasan 1 liter', 14000, 16000, 50, 10],
                ['Beras', 'Beras Ramos 5kg', 'Beras kualitas super 5kg', 60000, 65000, 30, 5],
                ['Bumbu & Rempah', 'Garam Dapur 250g', 'Garam beryodium', 2500, 3500, 100, 20]
            ];

            foreach ($samples as $sample) {
                $sheet->setCellValue('A' . $row, $sample[0]);
                $sheet->setCellValue('B' . $row, $sample[1]);
                $sheet->setCellValue('C' . $row, $sample[2]);
                $sheet->setCellValue('D' . $row, $sample[3]);
                $sheet->setCellValue('E' . $row, $sample[4]);
                $sheet->setCellValue('F' . $row, $sample[5]);
                $sheet->setCellValue('G' . $row, $sample[6]);
                $row++;
            }
        }

        // Auto-fit columns
        foreach (range(1, count($headers)) as $colIndex) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex);
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="template_import_produk.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    /**
     * Export all products to Excel.
     */
    public function exportExcel()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Produk');

        $headers = [
            'Nama Kategori',
            'Nama Produk',
            'Deskripsi',
            'Harga Modal',
            'Harga Jual',
            'Stok',
            'Stok Minimal'
        ];

        foreach ($headers as $colIndex => $header) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex + 1);
            $sheet->setCellValue($colLetter . '1', $header);
            $sheet->getStyle($colLetter . '1')->getFont()->setBold(true);
            $sheet->getStyle($colLetter . '1')->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('E0E0E0'); // Light grey header
            $sheet->getStyle($colLetter . '1')->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }

        $produkList = Produk::with('kategori')->orderBy('id', 'asc')->get();

        $row = 2;
        foreach ($produkList as $p) {
            $sheet->setCellValue('A' . $row, $p->kategori ? $p->kategori->nama : 'Tanpa Kategori');
            $sheet->setCellValue('B' . $row, $p->nama);
            $sheet->setCellValue('C' . $row, $p->deskripsi ?? '');
            $sheet->setCellValue('D' . $row, $p->hargamodal);
            $sheet->setCellValue('E' . $row, $p->hargajual);
            $sheet->setCellValue('F' . $row, $p->stok);
            $sheet->setCellValue('G' . $row, $p->stok_minimal);
            $row++;
        }

        // Auto-fit columns
        foreach (range(1, count($headers)) as $colIndex) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex);
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'data_produk_' . Carbon::now()->format('Ymd_His') . '.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }

    /**
     * Import products from Excel file path.
     *
     * @param string $filePath
     * @return array Summary of imported items ['total' => int, 'created' => int, 'updated' => int]
     * @throws \Exception
     */
    public function importExcel(string $filePath): array
    {
        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($filePath);
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($filePath);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        if (count($rows) <= 1) {
            throw new \Exception('File Excel kosong atau tidak memiliki data.');
        }

        // Remove header
        array_shift($rows);

        $createdCount = 0;
        $updatedCount = 0;

        DB::transaction(function () use ($rows, &$createdCount, &$updatedCount) {
            foreach ($rows as $index => $row) {
                // Skip empty rows where product name is missing
                $namaProduk = trim($row[1] ?? '');
                if (empty($namaProduk)) {
                    continue;
                }

                $kategoriNama = trim($row[0] ?? '');
                $deskripsi    = trim($row[2] ?? '');
                $hargaModal   = (float) ($row[3] ?? 0);
                $hargaJual    = (float) ($row[4] ?? 0);
                $stok         = (float) ($row[5] ?? 0);
                $stokMinimal  = (float) ($row[6] ?? 0);

                // Find or create category
                $kategoriId = null;
                if (!empty($kategoriNama) && strtolower($kategoriNama) !== 'tanpa kategori') {
                    $kategori = Kategori::firstOrCreate(['nama' => $kategoriNama]);
                    $kategoriId = $kategori->id;
                }

                // Check if product exists by name
                $produk = Produk::where('nama', $namaProduk)->first();

                if ($produk) {
                    // Update existing product
                    $stokSebelum = $produk->stok;

                    $produk->update([
                        'kategori_id'  => $kategoriId,
                        'deskripsi'    => $deskripsi,
                        'hargamodal'   => $hargaModal,
                        'hargajual'    => $hargaJual,
                        'stok'         => $stok,
                        'stok_minimal' => $stokMinimal,
                    ]);

                    // Record stock history if stock changed
                    if ($stokSebelum != $stok) {
                        $selisih = $stok - $stokSebelum;
                        RiwayatStok::create([
                            'produk_id'         => $produk->id,
                            'stok_sebelum'      => $stokSebelum,
                            'jumlah_penambahan' => $selisih,
                            'stok_sesudah'      => $stok,
                        ]);
                    }

                    $updatedCount++;
                } else {
                    // Create new product
                    $produk = Produk::create([
                        'nama'         => $namaProduk,
                        'kategori_id'  => $kategoriId,
                        'deskripsi'    => $deskripsi,
                        'hargamodal'   => $hargaModal,
                        'hargajual'    => $hargaJual,
                        'stok'         => $stok,
                        'stok_minimal' => $stokMinimal,
                    ]);

                    if ($stok > 0) {
                        RiwayatStok::create([
                            'produk_id'         => $produk->id,
                            'stok_sebelum'      => 0,
                            'jumlah_penambahan' => $stok,
                            'stok_sesudah'      => $stok,
                        ]);
                    }

                    $createdCount++;
                }
            }
        });

        return [
            'total'   => $createdCount + $updatedCount,
            'created' => $createdCount,
            'updated' => $updatedCount,
        ];
    }
}
