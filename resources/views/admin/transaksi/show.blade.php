@extends('admin.template')

@section('content')
    <style>
        .receipt-container {
            max-width: 500px;
            margin: 0 auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            font-family: 'Courier New', Courier, monospace;
            border: 1px solid #ddd;
        }

        .receipt-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .receipt-header h3 {
            font-weight: bold;
            margin-bottom: 5px;
            font-family: sans-serif;
        }

        .receipt-header p {
            margin: 0;
            font-size: 13px;
            color: #666;
            font-family: sans-serif;
        }

        .receipt-divider {
            border-top: 1px dashed #333;
            margin: 15px 0;
        }

        .receipt-details td {
            padding: 3px 0;
            font-size: 14px;
        }

        .receipt-items th {
            border-bottom: 1px dashed #333;
            padding-bottom: 5px;
            font-size: 14px;
        }

        .receipt-items td {
            padding: 8px 0 0 0;
            font-size: 14px;
            vertical-align: top;
        }

        .receipt-total {
            font-size: 16px;
            font-weight: bold;
        }

        .receipt-footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #777;
            font-family: sans-serif;
        }

        @media print {
            @page {
                size: 105mm 148.5mm;
                /* A6 = 1/4 A4 */
                margin: 5mm;
            }

            body * {
                visibility: hidden;
            }

            #print-area,
            #print-area * {
                visibility: visible;
            }

            #print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                border: none;
                box-shadow: none;
                padding: 0;
                font-size: 11px;
            }

            .no-print {
                display: none !important;
            }
        }

        @media print {

            * {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            html,
            body {
                margin: 0 !important;
                padding: 0 !important;
                background: white !important;
                display: block !important;
                width: 105mm !important;
                {{-- A6 lebar = 105mm --}} height: auto !important;
                min-height: unset !important;
            }

            #kartu {
                border: 1px solid black !important;
                box-shadow: none !important;
                width: 100% !important;
                min-height: unset !important;
                padding: 4mm !important;
                margin: 0 !important;
            }

            @page {
                size: A6 portrait;
                margin: 0;
            }
        }
    </style>

    <div class="row mb-3 no-print">
        <div class="col-12">
            <a href="{{ route('admin.transaksi.index') }}" class="btn btn-secondary btn-sm text-white">
                <i class="fas fa-arrow-left"></i> Kembali ke Riwayat
            </a>

            <button onclick="printTransaksiThermal({{ $transaksi->id }})" class="btn btn-info btn-sm ms-2 text-white">
                <i class="fas fa-print"></i> Print Thermal
            </button>

            <a href="{{ route('admin.transaksi.print', $transaksi->id) }}" class="btn btn-primary btn-sm ms-2">
                <i class="fas fa-print"></i> Print Biasa
            </a>

            <a href="{{ route('admin.transaksi.edit', $transaksi->id) }}" class="btn btn-warning btn-sm text-white ms-2">
                <i class="fas fa-edit"></i> Edit Transaksi
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <!-- Area Cetak Struk -->
            <div class="receipt-container" id="print-area">
                <div class="receipt-header">
                    <h3>{{ $website->nama }}</h3>
                    <p>{{ $website->deskripsi }}</p>
                    @if ($website->alamat)
                        <p>{{ $website->alamat }}</p>
                    @endif
                </div>

                <div class="receipt-divider"></div>

                <table class="w-100 receipt-details">
                    <tr>
                        <td style="width: 40%">Kode Transaksi</td>
                        <td style="width: 5%">:</td>
                        <td><strong>{{ $transaksi->kode_transaksi }}</strong></td>
                    </tr>
                    <tr>
                        <td>Tanggal</td>
                        <td>:</td>
                        <td>{{ $transaksi->tanggal->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td>Hari / Waktu</td>
                        <td>:</td>
                        <td>{{ $transaksi->hari }} / {{ $transaksi->created_at->format('H:i:s') }}</td>
                    </tr>
                    <tr>
                        <td>Kasir</td>
                        <td>:</td>
                        <td>{{ $user->name }}</td>
                    </tr>
                </table>

                <div class="receipt-divider"></div>

                <!-- Daftar Item Belanja -->
                <table class="w-100 receipt-items">
                    <thead>
                        <tr>
                            <th style="text-align: left;">Nama Barang</th>
                            <th style="text-align: center; width: 15%;">Qty</th>
                            <th style="text-align: right; width: 30%;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transaksi->detail as $item)
                            <tr>
                                <td>
                                    {{ $item->produk ? $item->produk->nama : 'Produk Terhapus' }}
                                    <br>
                                    <small style="color: #666;">@
                                        Rp{{ number_format($item->hargajual, 0, ',', '.') }}</small>
                                </td>
                                <td style="text-align: center;">{{ $item->jumlah }}</td>
                                <td style="text-align: right;">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="receipt-divider"></div>

                <!-- Total Pembayaran -->
                <table class="w-100 receipt-total">
                    <tr>
                        <td style="text-align: left;">TOTAL</td>
                        <td style="text-align: right; color: #28a745;">
                            Rp{{ number_format($transaksi->total, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: left; font-size: 14px; font-weight: normal;">TUNAI / BAYAR</td>
                        <td style="text-align: right; font-size: 14px; font-weight: normal;">
                            Rp{{ number_format($transaksi->bayar, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: left; font-size: 14px; font-weight: normal;">KEMBALIAN</td>
                        <td style="text-align: right; font-size: 14px; font-weight: normal;">
                            Rp{{ number_format($transaksi->kembalian, 0, ',', '.') }}</td>
                    </tr>
                </table>

                <div class="receipt-divider"></div>

                <div class="receipt-footer">
                    <p class="font-bold">*** Terima Kasih ***</p>
                    <p>Barang yang sudah dibeli tidak dapat ditukar atau dikembalikan.</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/qz-tray.js') }}"></script>
    <script>
        window.transaksiConfig = {
            printThermalUrl: "{{ url('/admin/transaksi') }}",
            printerName: "POS-58",
        };
    </script>
    <script src="{{ asset('js/transaksi-thermal-print.js') }}"></script>
@endsection
