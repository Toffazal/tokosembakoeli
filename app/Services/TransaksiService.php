<?php

namespace App\Services;

use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\Produk;
use App\Models\PrediksiPenjualan;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class TransaksiService
{
    /**
     * Download Excel template for import.
     */
    public function downloadTemplate()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Template Import');

        // Headers
        $headers = [
            'Tanggal (YYYY-MM-DD)',
            'Kode Transaksi',
            'Nama Produk',
            'Jumlah (Qty)',
            'Total',
            'Uang Bayar',
            'Uang Kembalian',
            'Weekend (1/0)',
            'Libur Nasional (1/0)',
            'Ramadhan (1/0)',
            'Idul Fitri (1/0)',
            'Idul Adha (1/0)',
            'Tahun Baru (1/0)'
        ];

        foreach ($headers as $colIndex => $header) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex + 1);
            $sheet->setCellValue($colLetter . '1', $header);
            $sheet->getStyle($colLetter . '1')->getFont()->setBold(true);
            $sheet->getStyle($colLetter . '1')->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFFF00'); // Yellow background
        }

        // Add sample rows based on actual products in the DB
        $sampleProducts = Produk::take(3)->get();
        $row = 2;
        $date = Carbon::now()->format('Y-m-d');

        foreach ($sampleProducts as $p) {
            $sampleTotal = $p->hargajual * 1.5;
            $sheet->setCellValue('A' . $row, $date);
            $sheet->setCellValue('B' . $row, 'TRX-' . Carbon::now()->format('Ymd') . '-0001');
            $sheet->setCellValue('C' . $row, $p->nama);
            $sheet->setCellValue('D' . $row, 1.5); // decimal quantity
            $sheet->setCellValue('E' . $row, $sampleTotal);
            $sheet->setCellValue('F' . $row, 100000);
            $sheet->setCellValue('G' . $row, 100000 - $sampleTotal);
            $sheet->setCellValue('H' . $row, Carbon::now()->isWeekend() ? 1 : 0);
            $sheet->setCellValue('I' . $row, 0);
            $sheet->setCellValue('J' . $row, 0);
            $sheet->setCellValue('K' . $row, 0);
            $sheet->setCellValue('L' . $row, 0);
            $sheet->setCellValue('M' . $row, 0);
            $row++;
        }

        // Auto-fit columns
        foreach (range(1, count($headers)) as $colIndex) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex);
            $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="template_import_transaksi.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }


    private function parseTanggalExcel($value)
    {
        if ($value === null || $value === '') {
            throw new \Exception("Tanggal kosong.");
        }

        // Kasus 1: Excel serial date number (angka)
        if (is_numeric($value)) {
            try {
                $dateObj = ExcelDate::excelToDateTimeObject($value);
                return Carbon::instance($dateObj);
            } catch (\Exception $e) {
                throw new \Exception("Gagal parse serial date Excel: '{$value}'");
            }
        }

        $value = trim($value);

        // Kasus 2 & 3: normalisasi '/' jadi '-' supaya satu alur parsing
        $normalized = str_replace('/', '-', $value);

        $formats = ['Y-m-d', 'Y-m-d H:i:s', 'd-m-Y'];
        foreach ($formats as $format) {
            $date = \DateTime::createFromFormat($format, $normalized);

            if ($date === false) {
                continue;
            }

            $errors = \DateTime::getLastErrors();

            // getLastErrors() bisa return false (tidak ada error tracking) — anggap valid
            $isValid = ($errors === false)
                || ($errors['warning_count'] === 0 && $errors['error_count'] === 0);

            if ($isValid) {
                return Carbon::instance($date);
            }
        }

        // Fallback terakhir
        try {
            return Carbon::parse($normalized);
        } catch (\Exception $e) {
            throw new \Exception("Format tanggal tidak dikenali: '{$value}'");
        }
    }

    /**
     * Import transactions from Excel.
     */
    public function importExcel($filePath)
    {
        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($filePath);
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($filePath);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        // Check if file is empty
        if (count($rows) <= 1) {
            throw new \Exception('File Excel kosong atau tidak memiliki data.');
        }

        // Read rows grouped by transaction code
        $transactionsData = [];
        $header = array_shift($rows); // Remove headers row

        foreach ($rows as $index => $row) {
            // Skip empty rows
            if (empty($row[0]) || empty($row[1]) || empty($row[2])) {
                continue;
            }

            $tanggal = $this->parseTanggalExcel($row[0]);
            $kodeTransaksi = trim($row[1]);
            $produkNama = trim($row[2]);
            $qty = (float)$row[3];
            $totalExcel = (float)($row[4] ?? 0);
            $bayar = (float)($row[5] ?? 0);
            $kembalian = (float)($row[6] ?? 0);
            $weekend = !empty($row[7]) ? 1 : 0;
            $liburNasional = !empty($row[8]) ? 1 : 0;
            $ramadhan = !empty($row[9]) ? 1 : 0;
            $idulFitri = !empty($row[10]) ? 1 : 0;
            $idulAdha = !empty($row[11]) ? 1 : 0;
            $tahunBaru = !empty($row[12]) ? 1 : 0;

            // Find product
            $produk = Produk::where('nama', $produkNama)->first();
            if (!$produk) {
                // Auto generate new product
                $produk = Produk::create([
                    'nama' => $produkNama,
                    'kategori_id' => null,
                    'deskripsi' => 'Produk diimpor otomatis dari Excel.',
                    'hargamodal' => 10000,
                    'hargajual' => 15000,
                    'stok' => 100,
                    'stok_minimal' => 10,
                ]);
            }

            if (!isset($transactionsData[$kodeTransaksi])) {
                $transactionsData[$kodeTransaksi] = [
                    'tanggal' => $tanggal,
                    'total_excel' => $totalExcel,
                    'bayar' => $bayar,
                    'kembalian' => $kembalian,
                    'is_weekend' => $weekend,
                    'is_libur_nasional' => $liburNasional,
                    'is_ramadhan' => $ramadhan,
                    'is_idul_fitri' => $idulFitri,
                    'is_idul_adha' => $idulAdha,
                    'is_tahun_baru' => $tahunBaru,
                    'details' => []
                ];
            }

            $transactionsData[$kodeTransaksi]['details'][] = [
                'produk' => $produk,
                'qty' => $qty
            ];
        }

        // Save transactions using a DB transaction
        DB::transaction(function () use ($transactionsData) {
            foreach ($transactionsData as $kode => $tData) {
                // If transaction already exists, skip or overwrite?
                // Let's delete existing transaction with the same code to overwrite/refresh cleanly
                $existing = Transaksi::where('kode_transaksi', $kode)->first();
                if ($existing) {
                    // Restore stock first
                    foreach ($existing->detail as $detail) {
                        if ($detail->produk) {
                            $detail->produk->stok += $detail->jumlah;
                            $detail->produk->save();
                        }
                    }
                    $existing->detail()->delete();
                    $existing->delete();
                }

                // Helper to get Indonesian day
                $dateObj = $tData['tanggal'];
                $daysMap = [
                    'Sunday' => 'Minggu',
                    'Monday' => 'Senin',
                    'Tuesday' => 'Selasa',
                    'Wednesday' => 'Rabu',
                    'Thursday' => 'Kamis',
                    'Friday' => 'Jumat',
                    'Saturday' => 'Sabtu'
                ];
                $hariIndo = $daysMap[$dateObj->format('l')] ?? 'Senin';

                $transaksi = new Transaksi();
                $transaksi->kode_transaksi = $kode;
                $transaksi->tanggal = $dateObj;
                $transaksi->bulan = $dateObj->month;
                $transaksi->tahun = $dateObj->year;
                $transaksi->hari = $hariIndo;
                $transaksi->bayar = $tData['bayar'];
                $transaksi->kembalian = $tData['kembalian'];
                $transaksi->is_weekend = $tData['is_weekend'];
                $transaksi->is_libur_nasional = $tData['is_libur_nasional'];
                $transaksi->is_ramadhan = $tData['is_ramadhan'];
                $transaksi->is_idul_fitri = $tData['is_idul_fitri'];
                $transaksi->is_idul_adha = $tData['is_idul_adha'];
                $transaksi->is_tahun_baru = $tData['is_tahun_baru'];

                // Calculate totals
                $total = 0;
                $keuntungan = 0;

                $transaksi->total = 0; // Temp
                $transaksi->keuntungan = 0; // Temp
                $transaksi->save();

                foreach ($tData['details'] as $det) {
                    $p = $det['produk'];
                    $qty = $det['qty'];
                    $subtotal = $p->hargajual * $qty;
                    $profit = ($p->hargajual - $p->hargamodal) * $qty;

                    $total += $subtotal;
                    $keuntungan += $profit;

                    // Save Detail
                    $detail = new TransaksiDetail();
                    $detail->transaksi_id = $transaksi->id;
                    $detail->produk_id = $p->id;
                    $detail->jumlah = $qty;
                    $detail->hargamodal = $p->hargamodal;
                    $detail->hargajual = $p->hargajual;
                    $detail->subtotal = $subtotal;
                    $detail->save();

                    // Deduct stock
                    $p->stok -= $qty;
                    $p->save();
                }

                // Update totals
                $transaksi->total = $total;
                $transaksi->keuntungan = $keuntungan;
                $transaksi->save();
            }
        });
    }

    /**
     * Export Transactions and ML predictions with Chart.
     */
    public function exportExcel()
    {
        $spreadsheet = new Spreadsheet();

        // Sheet 1: Riwayat Transaksi Detail
        $sheet1 = $spreadsheet->getActiveSheet();
        $sheet1->setTitle('Riwayat Transaksi');

        $headers1 = [
            'Tanggal',
            'Kode Transaksi',
            'Nama Produk',
            'Kuantitas',
            'Harga Modal (Rp)',
            'Harga Jual (Rp)',
            'Subtotal (Rp)',
            'Keuntungan (Rp)',
            'Weekend',
            'Libur Nasional',
            'Ramadhan',
            'Idul Fitri',
            'Idul Adha',
            'Tahun Baru'
        ];

        foreach ($headers1 as $colIndex => $header) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex + 1);
            $sheet1->setCellValue($colLetter . '1', $header);
            $sheet1->getStyle($colLetter . '1')->getFont()->setBold(true);
            $sheet1->getStyle($colLetter . '1')->getFill()
                ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FFFF00'); // Yellow background
        }

        $details = TransaksiDetail::with('transaksi', 'produk')->latest()->get();
        $row = 2;

        foreach ($details as $d) {
            $t = $d->transaksi;

            // Hitung modal dan keuntungan per baris detail produk
            $modal = (float)($d->hargamodal > 0 ? $d->hargamodal : ($d->produk ? $d->produk->hargamodal : 0));
            $keuntunganDetail = ((float)$d->hargajual - $modal) * (float)$d->jumlah;

            $sheet1->setCellValue('A' . $row, $t ? $t->tanggal->format('Y-m-d') : '');
            $sheet1->setCellValue('B' . $row, $t ? $t->kode_transaksi : '');
            $sheet1->setCellValue('C' . $row, $d->produk ? $d->produk->nama : 'Produk Terhapus');
            $sheet1->setCellValue('D' . $row, (float)$d->jumlah);
            $sheet1->setCellValue('E' . $row, $modal);
            $sheet1->setCellValue('F' . $row, (float)$d->hargajual);
            $sheet1->setCellValue('G' . $row, (float)$d->subtotal);
            $sheet1->setCellValue('H' . $row, (float)$keuntunganDetail);
            $sheet1->setCellValue('I' . $row, (int)($t ? $t->is_weekend : 0));
            $sheet1->setCellValue('J' . $row, (int)($t ? $t->is_libur_nasional : 0));
            $sheet1->setCellValue('K' . $row, (int)($t ? $t->is_ramadhan : 0));
            $sheet1->setCellValue('L' . $row, (int)($t ? $t->is_idul_fitri : 0));
            $sheet1->setCellValue('M' . $row, (int)($t ? $t->is_idul_adha : 0));
            $sheet1->setCellValue('N' . $row, (int)($t ? $t->is_tahun_baru : 0));
            $row++;
        }

        // Auto-fit columns for sheet 1
        foreach (range(1, count($headers1)) as $colIndex) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex);
            $sheet1->getColumnDimension($colLetter)->setAutoSize(true);
        }

        // Sheet 2: Proyeksi Penjualan AI
        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('Proyeksi Penjualan (ML)');

        $headers2 = [
            'No',
            'Tanggal Target',
            'Prediksi RF',
            'Prediksi XGB',
            'Rata-Rata Prediksi'
        ];

        foreach ($headers2 as $colIndex => $header) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex + 1);
            $sheet2->setCellValue($colLetter . '1', $header);
            $sheet2->getStyle($colLetter . '1')->getFont()->setBold(true);
        }

        // Aggregate predictions for the next 7 days
        $predictions = PrediksiPenjualan::select(
            'tanggal_prediksi',
            DB::raw('SUM(prediksi_rf) as total_rf'),
            DB::raw('SUM(prediksi_xgb) as total_xgb')
        )
            ->whereDate('tanggal_prediksi', '>=', now())
            ->groupBy('tanggal_prediksi')
            ->orderBy('tanggal_prediksi', 'asc')
            ->take(7)
            ->get();

        $row = 2;
        foreach ($predictions as $idx => $p) {
            $sheet2->setCellValue('A' . $row, $idx + 1);
            $sheet2->setCellValue('B' . $row, $p->tanggal_prediksi->format('Y-m-d'));
            $sheet2->setCellValue('C' . $row, (float)round($p->total_rf, 2));
            $sheet2->setCellValue('D' . $row, (float)round($p->total_xgb, 2));
            $sheet2->setCellValue('E' . $row, '=AVERAGE(C' . $row . ':D' . $row . ')');
            $row++;
        }

        // Auto-fit columns for sheet 2
        foreach (range(1, count($headers2)) as $colIndex) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIndex);
            $sheet2->getColumnDimension($colLetter)->setAutoSize(true);
        }

        // Add a line chart for the ML prediction values on Sheet 2
        if ($predictions->count() > 0) {
            $lastDataRow = $row - 1;

            // X-Axis categories (Dates)
            $categories = [
                new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, '\'Proyeksi Penjualan (ML)\'!$B$2:$B$' . $lastDataRow, null, $predictions->count())
            ];

            // Y-Axis values (RF and XGB predictions)
            $values = [
                new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, '\'Proyeksi Penjualan (ML)\'!$C$2:$C$' . $lastDataRow, null, $predictions->count()),
                new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, '\'Proyeksi Penjualan (ML)\'!$D$2:$D$' . $lastDataRow, null, $predictions->count())
            ];

            // Legends
            $labels = [
                new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, '\'Proyeksi Penjualan (ML)\'!$C$1', null, 1),
                new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, '\'Proyeksi Penjualan (ML)\'!$D$1', null, 1)
            ];

            $series = new DataSeries(
                DataSeries::TYPE_LINECHART,
                DataSeries::GROUPING_STANDARD,
                range(0, count($values) - 1),
                $labels,
                $categories,
                $values
            );

            $plotArea = new PlotArea(null, [$series]);
            $legend = new Legend(Legend::POSITION_BOTTOM, null, false);
            $title = new Title('Proyeksi Penjualan Agregat AI (7 Hari Ke Depan)');

            $chart = new Chart(
                'ml_chart',
                $title,
                $legend,
                $plotArea,
                true,
                DataSeries::EMPTY_AS_GAP,
                null,
                null
            );

            // Position and size of the chart on Sheet 2
            $chart->setTopLeftPosition('G2');
            $chart->setBottomRightPosition('P18');

            $sheet2->addChart($chart);
        }

        $writer = new Xlsx($spreadsheet);
        $writer->setIncludeCharts(true);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="laporan_penjualan_ml_export.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
        exit;
    }
}
