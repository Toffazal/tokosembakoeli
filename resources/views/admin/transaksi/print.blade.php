<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Struk Transaksi - {{ $transaksi->kode_transaksi }}</title>
    <meta name="robots" content="noindex,nofollow">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            background: #f5f5f5;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        #struk {
            width: 300px;
            padding: 15px 12px;
            background: white;
            color: black;
            border: 1px solid #ccc;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .header h5 {
            font-size: 13px;
            font-weight: 700;
            margin: 4px 0;
            font-family: sans-serif;
        }

        .header p {
            font-size: 10px;
            color: #666;
            margin: 0;
            font-family: sans-serif;
        }

        .divider {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            font-size: 11px;
            padding: 1px 0;
            vertical-align: top;
        }

        .items-table th {
            border-bottom: 1px dashed #000;
            font-size: 11px;
            padding-bottom: 4px;
            text-align: left;
        }

        .items-table td {
            font-size: 11px;
            padding: 4px 0 0 0;
            vertical-align: top;
        }

        .total-table td {
            font-size: 12px;
            font-weight: 700;
            padding: 2px 0;
        }

        .footer {
            text-align: center;
            margin-top: 10px;
            font-size: 10px;
            color: #666;
            font-family: sans-serif;
        }

        @media print {

            html,
            body {
                margin: 0 !important;
                padding: 0 !important;
                background: white !important;
                display: block !important;
                width: 105mm !important;
                {{-- A6 lebar = 105mm, 1/4 A4 --}} height: auto !important;
                min-height: unset !important;
            }

            #struk {
                border: none !important;
                box-shadow: none !important;
                width: 100% !important;
                padding: 4mm !important;
                margin: 0 !important;
            }

            @page {
                size: A6 portrait;
                margin: 0;
            }
        }
    </style>
</head>

<body>
    <div id="struk">
        <div class="header">
            <h5>{{ $website->nama }}</h5>
            <p>{{ $website->deskripsi }}</p>
            @if ($website->alamat)
                <p>{{ $website->alamat }}</p>
            @endif
        </div>

        <div class="divider"></div>

        <table class="info-table">
            <tr>
                <td style="width: 40%">Kode</td>
                <td style="width: 5%">:</td>
                <td><strong>{{ $transaksi->kode_transaksi }}</strong></td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>:</td>
                <td>{{ $transaksi->tanggal->format('d F Y') }}</td>
            </tr>
            <tr>
                <td>Hari/Waktu</td>
                <td>:</td>
                <td>{{ $transaksi->hari }} / {{ $transaksi->created_at->format('H:i:s') }}</td>
            </tr>
            <tr>
                <td>Kasir</td>
                <td>:</td>
                <td>{{ $user->name }}</td>
            </tr>
        </table>

        <div class="divider"></div>

        <table class="items-table">
            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th style="text-align:center;">Qty</th>
                    <th style="text-align:right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaksi->detail as $item)
                    <tr>
                        <td>
                            {{ $item->produk ? $item->produk->nama : 'Produk Terhapus' }}
                            <br>
                            <small style="color:#666;">Rp{{ number_format($item->hargajual, 0, ',', '.') }}</small>
                        </td>
                        <td style="text-align:center;">{{ $item->jumlah }}</td>
                        <td style="text-align:right;">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="divider"></div>

        <table class="total-table">
            <tr>
                <td>TOTAL</td>
                <td style="text-align:right; color:#28a745;">Rp{{ number_format($transaksi->total, 0, ',', '.') }}</td>
            </tr>
            <tr style="font-size: 11px; font-weight: normal;">
                <td>TUNAI/BAYAR</td>
                <td style="text-align:right;">Rp{{ number_format($transaksi->bayar, 0, ',', '.') }}</td>
            </tr>
            <tr style="font-size: 11px; font-weight: normal;">
                <td>KEMBALIAN</td>
                <td style="text-align:right;">Rp{{ number_format($transaksi->kembalian, 0, ',', '.') }}</td>
            </tr>
        </table>

        <div class="divider"></div>

        <div class="footer">
            <p><strong>*** Terima Kasih ***</strong></p>
            <p>Barang yang sudah dibeli tidak dapat ditukar atau dikembalikan.</p>
        </div>
    </div>

    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 150);
        };

        window.onafterprint = function() {
            window.history.back();
        };
    </script>
</body>

</html>
