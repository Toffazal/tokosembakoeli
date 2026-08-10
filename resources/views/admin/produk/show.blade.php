@extends('admin.template')

@section('content')
    <div class="row mb-3">
        <div class="col-12">
            <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary btn-sm text-white">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <a href="{{ route('admin.produk.edit', $produk->id) }}" class="btn btn-warning btn-sm text-white ms-2">
                <i class="fas fa-edit"></i> Edit Produk
            </a>
        </div>
    </div>

    <!-- Row Detail Produk (Bawaan Kode Kamu) -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="white-box">
                <div class="row">
                    <!-- Kolom Foto -->
                    <div class="col-md-4 text-center mb-4 mb-md-0">
                        @if ($produk->foto)
                            <img src="{{ asset('uploads/produk/' . $produk->foto) }}" alt="{{ $produk->nama }}"
                                class="img-fluid img-thumbnail rounded shadow-sm"
                                style="max-height: 350px; object-fit: cover; width: 100%;">
                        @else
                            <div class="bg-light text-center py-5 rounded border">
                                <i class="fas fa-box fa-5x text-muted mb-3"></i>
                                <p class="text-muted mb-0">Tidak ada foto produk</p>
                            </div>
                        @endif
                    </div>

                    <!-- Kolom Informasi Detail -->
                    <div class="col-md-8">
                        <h2 class="font-bold mb-3">{{ $produk->nama }}</h2>

                        <div class="table-responsive">
                            <table class="table table-borderless">
                                <tbody>
                                    <tr>
                                        <th>Kategori</th>
                                        <td>
                                            @if ($produk->kategori)
                                                <span class="badge bg-info text-white">{{ $produk->kategori->nama }}</span>
                                            @else
                                                <span class="text-muted">Tanpa Kategori</span>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Harga Modal</th>
                                        <td><strong
                                                class="text-muted">Rp{{ number_format($produk->hargamodal, 0, ',', '.') }}</strong>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Harga Jual</th>
                                        <td><strong
                                                class="text-success fs-5">Rp{{ number_format($produk->hargajual, 0, ',', '.') }}</strong>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Estimasi Keuntungan</th>
                                        <td>
                                            @php
                                                $profit = $produk->hargajual - $produk->hargamodal;
                                            @endphp
                                            <strong class="text-primary">
                                                Rp{{ number_format($profit, 0, ',', '.') }}
                                                @if ($produk->hargamodal > 0)
                                                    ({{ number_format(($profit / $produk->hargamodal) * 100, 1) }}%)
                                                @endif
                                            </strong>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Stok Saat Ini</th>
                                        <td>
                                            <span
                                                class="badge {{ $produk->stok <= $produk->stok_minimal ? 'bg-danger' : 'bg-success' }} text-white">
                                                {{ $produk->stok }}
                                            </span>
                                            @if ($produk->stok <= $produk->stok_minimal)
                                                <small class="text-danger ms-2 d-block d-sm-inline mt-1">
                                                    <i class="fas fa-exclamation-triangle"></i> Stok kritis (di bawah batas
                                                    minimal)!
                                                </small>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Batas Stok Minimal</th>
                                        <td>{{ $produk->stok_minimal }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="border-top pt-3 mt-3">
                            <h5 class="font-bold">Deskripsi Produk</h5>
                            <p class="text-muted mt-2" style="white-space: pre-line; line-height: 1.6;">
                                {{ $produk->deskripsi ?: 'Tidak ada deskripsi untuk produk ini.' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- SECTION BARU: GRAFIK & ANALISIS HASIL ML   -->
    <!-- ========================================== -->
    <div class="row">
        <div class="col-12">
            <div class="white-box">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="font-bold text-dark m-0">
                        <i class="fas fa-chart-line text-primary me-2"></i> Grafik Hasil Prediksi Penjualan
                    </h4>
                    <span class="badge bg-primary text-white">
                        <i class="fas fa-robot me-1"></i> Random Forest vs XGBoost
                    </span>
                </div>
                <hr>

                @if (count($chartLabels) > 0)
                    <!-- Ringkasan Evaluasi Akurasi (MAE) -->
                    <div class="row mb-4 text-center">
                        <div class="col-md-6 mb-2 mb-md-0">
                            <div class="p-3 border rounded bg-light">
                                <h6 class="text-muted mb-1">Akurasi Error Random Forest (MAE)</h6>
                                <h3 class="font-bold text-success m-0">{{ number_format($maeRF, 2) }}</h3>
                                <small class="text-muted">*Makin mendekati 0 makin akurat</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light">
                                <h6 class="text-muted mb-1">Akurasi Error XGBoost (MAE)</h6>
                                <h3 class="font-bold text-info m-0">{{ number_format($maeXGB, 2) }}</h3>
                                <small class="text-muted">*Makin mendekati 0 makin akurat</small>
                            </div>
                        </div>
                    </div>

                    <!-- Canvas Tempat Grafik Digambar -->
                    <div class="chart-container" style="position: relative; height:350px; width:100%">
                        <canvas id="predictionChart"></canvas>
                    </div>

                    <!-- Tabel Detail Hasil Tebakan per Tanggal -->
                    <div class="table-responsive mt-4">
                        <h5 class="font-bold mb-3">Detail Angka Prediksi Penjualan</h5>
                        <table id="tabelPrediksi"
                            class="table table-striped table-hover align-middle table-bordered text-nowrap">
                            <thead>
                                <tr>
                                    <th>Tanggal Target</th>
                                    <th>Prediksi Random Forest</th>
                                    <th>Prediksi XGBoost</th>
                                    <th>Rata-Rata Tebakan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($produk->prediksiPenjualan as $pred)
                                    @php
                                        $avg = ($pred->prediksi_rf + $pred->prediksi_xgb) / 2;
                                    @endphp
                                    <tr>
                                        <td><strong>{{ $pred->tanggal_prediksi->format('d F Y') }}</strong></td>
                                        <td><span
                                                class="badge bg-success text-white fs-3">{{ number_format($pred->prediksi_rf, 1) }}</span>
                                        </td>
                                        <td><span
                                                class="badge bg-info text-white fs-3">{{ number_format($pred->prediksi_xgb, 1) }}</span>
                                        </td>
                                        <td><strong>{{ number_format($avg, 1) }}</strong></td>
                                        <td>
                                            @if ($avg > $produk->stok)
                                                <span class="text-danger font-bold"><i
                                                        class="fas fa-exclamation-circle"></i> Potensi Kehabisan
                                                    Stok!</span>
                                            @else
                                                <span class="text-success"><i class="fas fa-check-circle"></i> Stok
                                                    Cukup</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <!-- State Jika Belum Ada Data Prediksi -->
                    <div class="text-center py-5">
                        <i class="fas fa-brain fa-4x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada data hasil prediksi untuk produk ini.</h5>
                        <p class="text-muted">Jalankan pelatihan model Python AI terlebih dahulu untuk memunculkan grafik
                            prediksi.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- SECTION BARU: RIWAYAT PENAMBAHAN STOK      -->
    <!-- ========================================== -->
    <div class="row">
        <div class="col-12">
            <div class="white-box">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="font-bold text-dark m-0">
                        <i class="fas fa-history text-info me-2"></i> Riwayat Penambahan Stok
                    </h4>
                    <span class="badge bg-info text-white">
                        <i class="fas fa-boxes me-1"></i> Log Perubahan Stok
                    </span>
                </div>
                <hr>

                <div class="table-responsive">
                    <table id="riwayatStokTables" class="table table-striped table-hover align-middle table-bordered">
                        <thead>
                            <tr>
                                <th style="width: 5%">No</th>
                                <th>Waktu / Tanggal</th>
                                <th>Stok Sebelum</th>
                                <th>Jumlah Penambahan</th>
                                <th>Stok Sesudah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($produk->riwayatStok as $riwayat)
                                <tr>
                                    <td>{{ $loop->iteration }}.</td>
                                    <td>{{ $riwayat->created_at->format('d M Y - H:i:s') }}</td>
                                    <td>{{ number_format($riwayat->stok_sebelum, 2, ',', '.') }}</td>
                                    <td><strong
                                            class="text-success">+{{ number_format($riwayat->jumlah_penambahan, 2, ',', '.') }}</strong>
                                    </td>
                                    <td><strong>{{ number_format($riwayat->stok_sesudah, 2, ',', '.') }}</strong></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('scripts')
    <!-- Script Chart.js & DataTables -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // Inisialisasi DataTable untuk riwayat stok
            if (typeof $ !== 'undefined') {
                $('#riwayatStokTables').DataTable({
                    "language": {
                        "emptyTable": "Belum ada riwayat penambahan stok untuk produk ini."
                    }
                });

                $('#tabelPrediksi').DataTable({
                    "language": {
                        "emptyTable": "Belum ada data prediksi untuk produk ini."
                    }
                });
            }

            const labels = {!! json_encode($chartLabels) !!};
            const dataRF = {!! json_encode($dataRF) !!};
            const dataXGB = {!! json_encode($dataXGB) !!};

            if (labels.length > 0) {
                const ctx = document.getElementById('predictionChart').getContext('2d');
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                                label: 'Prediksi Random Forest',
                                data: dataRF,
                                borderColor: '#28a745', // Warna Hijau
                                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                                borderWidth: 3,
                                fill: true,
                                tension: 0.3
                            },
                            {
                                label: 'Prediksi XGBoost',
                                data: dataXGB,
                                borderColor: '#17a2b8', // Warna Biru Cyan
                                backgroundColor: 'rgba(23, 162, 184, 0.1)',
                                borderWidth: 3,
                                fill: true,
                                tension: 0.3
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                            },
                            tooltip: {
                                mode: 'index',
                                intersect: false,
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Jumlah Terjual (Estimasi)'
                                }
                            },
                            x: {
                                title: {
                                    display: true,
                                    text: 'Tanggal Target'
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endsection
