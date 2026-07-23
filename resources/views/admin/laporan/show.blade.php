@extends('admin.template')

@section('content')
    <!-- Header & Navigation -->
    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <a href="{{ route('admin.laporan.index') }}" class="btn btn-secondary text-white btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
            <div>
                <button onclick="printDiv('laporan')" class="btn btn-primary btn-sm">
                    <i class="fas fa-print me-1"></i> Cetak Laporan
                </button>
            </div>
        </div>
    </div>

    <div id="laporan">
        <h3 class="font-bold text-dark mb-3">
            <i class="fas fa-chart-line text-primary me-2"></i> Detail Penjualan: {{ $namaHari }},
            {{ $dateObj->format('d F Y') }}
        </h3>

        <!-- Ringkasan Statistik Hari Ini -->
        <div class="row">
            <div class="col-md-3 col-sm-6">
                <div class="white-box p-3 border rounded">
                    <small class="text-muted text-uppercase font-bold d-block mb-1">Total Omset (Pendapatan)</small>
                    <h3 class="font-bold text-success m-0">Rp{{ number_format($totalOmset, 0, ',', '.') }}</h3>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="white-box p-3 border rounded">
                    <small class="text-muted text-uppercase font-bold d-block mb-1">Keuntungan Bersih</small>
                    <h3 class="font-bold text-primary m-0">Rp{{ number_format($totalKeuntungan, 0, ',', '.') }}</h3>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="white-box p-3 border rounded">
                    <small class="text-muted text-uppercase font-bold d-block mb-1">Total Unit Terjual</small>
                    <h3 class="font-bold text-dark m-0">{{ number_format($totalItemsSold, 2, ',', '.') }} <small
                            class="fs-6 text-muted font-normal">pcs/kg</small></h3>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="white-box p-3 border rounded">
                    <small class="text-muted text-uppercase font-bold d-block mb-1">Jumlah Transaksi</small>
                    <h3 class="font-bold text-info m-0">{{ $totalTransaksi }} <small
                            class="fs-6 text-muted font-normal">transaksi</small></h3>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- SECTION ANALISIS MACHINE LEARNING (AI)     -->
        <!-- ========================================== -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="white-box">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="font-bold text-dark m-0">
                            <i class="fas fa-brain text-primary me-2"></i> Analisis & Evaluasi Machine Learning (ML)
                        </h4>
                        <span class="badge bg-primary text-white p-2">
                            <i class="fas fa-robot me-1"></i> Random Forest vs XGBoost Engine
                        </span>
                    </div>
                    <hr>

                    @if ($prediksiMl->count() > 0)
                        <!-- Metrics Evaluasi ML -->
                        <div class="row text-center">
                            <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
                                <div class="p-3 border rounded bg-light">
                                    <small class="text-muted d-block mb-1">Total Penjualan Nyata</small>
                                    <h4 class="font-bold text-dark m-0">{{ number_format($totalItemsSold, 1) }} unit</h4>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 mb-2 mb-md-0">
                                <div class="p-3 border rounded bg-light">
                                    <small class="text-muted d-block mb-1">Estimasi Machine Learning</small>
                                    <h4 class="font-bold text-primary m-0">{{ number_format($avgPrediksiTotal, 1) }} unit
                                    </h4>
                                    <small class="text-muted text-xs">(RF: {{ $prediksiRfTotal }} | XGB:
                                        {{ $prediksiXgbTotal }})</small>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6 mb-2 mb-sm-0">
                                <div class="p-3 border rounded bg-light">
                                    <small class="text-muted d-block mb-1">Selisih Realita vs Model</small>
                                    <h4 class="font-bold {{ $selisihUnit >= 0 ? 'text-success' : 'text-danger' }} m-0">
                                        {{ $selisihUnit >= 0 ? '+' : '' }}{{ $selisihUnit }} unit
                                    </h4>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="p-3 border rounded bg-light">
                                    <small class="text-muted d-block mb-1">Tingkat Keselarasan AI</small>
                                    <h4 class="font-bold text-success m-0">{{ $akurasiPersen }}%</h4>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-info d-flex align-items-center mb-4">
                            <i class="fas fa-info-circle fa-2x me-3"></i>
                            <div>
                                <strong>Informasi Evaluasi AI:</strong> Tidak ada record proyeksi sampel ML yang tersimpan
                                khusus untuk tanggal ini. Namun, sistem tetap memproses analitik penjualan nyata dari
                                database
                                transaksi.
                            </div>
                        </div>
                    @endif

                    <!-- Charts Section -->
                    <div class="row">
                        <!-- Chart 1: Perbandingan Realisasi Penjualan Nyata vs Prediksi AI -->
                        <div class="col-md-7 mb-4 mb-md-0">
                            <div class="border rounded p-3 bg-white" style="height: 100%;">
                                <h5 class="font-bold text-dark mb-2">Estimasi AI vs Penjualan Nyata</h5>
                                <small class="text-muted d-block mb-3">Perbandingan estimasi algoritma Machine Learning
                                    terhadap
                                    realisasi barang terjual</small>
                                <div style="position: relative; height: 260px; width: 100%;">
                                    <canvas id="mlComparisonChart"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Chart 2: Distribusi Penjualan per Kategori -->
                        <div class="col-md-5">
                            <div class="border rounded p-3 bg-white" style="height: 100%;">
                                <h5 class="font-bold text-dark mb-2">Kontribusi Omset per Kategori</h5>
                                <small class="text-muted d-block mb-3">Proporsi omset penjualan berdasarkan kategori produk
                                    pada
                                    hari ini</small>
                                <div style="position: relative; height: 260px; width: 100%;">
                                    <canvas id="categoryPieChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- TABEL BREAKDOWN PRODUK TERJUAL HARI INI    -->
        <!-- ========================================== -->
        <div class="row mb-2">
            <div class="col-12">
                <div class="white-box">
                    <h4 class="font-bold text-dark mb-3">
                        <i class="fas fa-boxes text-info me-2"></i> Rincian Produk Terjual Pada
                        {{ $dateObj->format('d M Y') }}
                    </h4>
                    <div class="table-responsive">
                        <table id="produkTables" class="table table-hover align-middle table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th>Nama Produk</th>
                                    <th>Kategori</th>
                                    <th>Kuantitas Terjual</th>
                                    <th>Total Omset (Subtotal)</th>
                                    <th>Keuntungan Bersih</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($produkTerjual as $pt)
                                    <tr>
                                        <td>{{ $loop->iteration }}.</td>
                                        <td><strong>{{ $pt->produk_nama }}</strong></td>
                                        <td><span
                                                class="badge bg-secondary">{{ $pt->kategori_nama ?: 'Tanpa Kategori' }}</span>
                                        </td>
                                        <td><strong
                                                class="text-dark">{{ number_format($pt->total_qty, 2, ',', '.') }}</strong>
                                        </td>
                                        <td><strong
                                                class="text-success">Rp{{ number_format($pt->total_subtotal, 0, ',', '.') }}</strong>
                                        </td>
                                        <td><strong
                                                class="text-primary">Rp{{ number_format($pt->total_keuntungan, 0, ',', '.') }}</strong>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- TABEL RIWAYAT TRANSAKSI HARI INI           -->
        <!-- ========================================== -->
        <div class="row">
            <div class="col-12">
                <div class="white-box">
                    <h4 class="font-bold text-dark mb-3">
                        <i class="fas fa-receipt text-warning me-2"></i> Daftar Transaksi Kasir Pada
                        {{ $dateObj->format('d M Y') }}
                    </h4>
                    <div class="table-responsive">
                        <table id="transaksiTables" class="table table-hover align-middle table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 5%">No</th>
                                    <th>Kode Transaksi</th>
                                    <th>Waktu / Jam</th>
                                    <th>Total Belanja</th>
                                    <th>Uang Bayar</th>
                                    <th>Kembalian</th>
                                    <th>Keuntungan</th>
                                    <th style="width: 10%" class="text-center no-print">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transaksi as $t)
                                    <tr>
                                        <td>{{ $loop->iteration }}.</td>
                                        <td><strong>{{ $t->kode_transaksi }}</strong></td>
                                        <td>{{ $t->created_at ? $t->created_at->format('H:i:s') : '-' }} WIB</td>
                                        <td><strong
                                                class="text-success">Rp{{ number_format($t->total, 0, ',', '.') }}</strong>
                                        </td>
                                        <td>Rp{{ number_format($t->bayar, 0, ',', '.') }}</td>
                                        <td>Rp{{ number_format($t->kembalian, 0, ',', '.') }}</td>
                                        <td><strong
                                                class="text-primary">Rp{{ number_format($t->keuntungan, 0, ',', '.') }}</strong>
                                        </td>
                                        <td class="text-center no-print">
                                            <a href="{{ route('admin.transaksi.show', $t->id) }}"
                                                class="btn btn-outline-info btn-sm" title="Lihat Struk Transaksi">
                                                <i class="fas fa-receipt me-1"></i> Struk
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            // DataTables setup
            $('#produkTables').DataTable();
            $('#transaksiTables').DataTable();

            // 1. Chart Realisasi vs Estimasi AI
            const ctxMl = document.getElementById('mlComparisonChart').getContext('2d');
            new Chart(ctxMl, {
                type: 'bar',
                data: {
                    labels: ['Realisasi Nyata', 'Prediksi RF', 'Prediksi XGBoost', 'Rata-Rata ML'],
                    datasets: [{
                        label: 'Kuantitas Unit (pcs/kg)',
                        data: [
                            {{ $totalItemsSold }},
                            {{ $prediksiRfTotal }},
                            {{ $prediksiXgbTotal }},
                            {{ $avgPrediksiTotal }}
                        ],
                        backgroundColor: ['#28a745', '#17a2b8', '#007bff', '#ffc107'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Total Terjual (Unit)'
                            }
                        }
                    }
                }
            });

            // 2. Chart Distribusi Omset Kategori
            const catLabels = {!! json_encode($chartCatLabels) !!};
            const catData = {!! json_encode($chartCatData) !!};

            if (catLabels.length > 0) {
                const ctxCat = document.getElementById('categoryPieChart').getContext('2d');
                new Chart(ctxCat, {
                    type: 'doughnut',
                    data: {
                        labels: catLabels,
                        datasets: [{
                            data: catData,
                            backgroundColor: ['#007bff', '#28a745', '#17a2b8', '#ffc107', '#dc3545',
                                '#6610f2'
                            ],
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        let label = context.label || '';
                                        if (label) label += ': ';
                                        if (context.parsed !== null) {
                                            label += 'Rp' + new Intl.NumberFormat('id-ID').format(
                                                context.parsed);
                                        }
                                        return label;
                                    }
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endsection
