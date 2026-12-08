@extends('admin.template')

@section('content')
    <!-- Header & Quick Action -->
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h3 class="font-bold text-dark mb-0">Dashboard & Pusat Prediksi AI</h3>
            <p class="text-muted mb-0">Selamat datang kembali, {{ $user->name }}!</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <!-- Tombol Tambah Transaksi -->
            <a href="{{ route('admin.transaksi.create') }}" class="btn btn-primary btn-lg shadow-sm">
                <i class="fas fa-plus-circle me-1"></i> Tambah Transaksi Baru
            </a>
        </div>
    </div>

    <!-- Ringkasan Stat Cards -->
    <div class="row">
        <div class="col-md-3 col-sm-6 mb-2cd ../ mb-md-0">
            <div class="white-box border-start border-primary border-4 rounded">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted text-uppercase small font-bold">Total Produk</span>
                        <h3 class="font-bold text-dark mt-1 mb-0">{{ $totalProduk }}</h3>
                    </div>
                    <div class="bg-light-primary p-3 rounded-circle">
                        <i class="fas fa-box fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-2cd ../ mb-md-0">
            <div class="white-box border-start border-success border-4 rounded">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted text-uppercase small font-bold">Total Transaksi</span>
                        <h3 class="font-bold text-dark mt-1 mb-0">{{ number_format($totalTransaksi) }}</h3>
                    </div>
                    <div class="bg-light-success p-3 rounded-circle">
                        <i class="fas fa-shopping-cart fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 mb-2cd ../ mb-md-0">
            <div class="white-box border-start border-info border-4 rounded">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted text-uppercase small font-bold">Total Omset</span>
                        <h3 class="font-bold text-dark mt-1 mb-0">Rp{{ number_format($totalOmset, 0, ',', '.') }}</h3>
                    </div>
                    <div class="bg-light-info p-3 rounded-circle">
                        <i class="fas fa-wallet fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="white-box border-start border-warning border-4 rounded">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted text-uppercase small font-bold">Estimasi Profit</span>
                        <h3 class="font-bold text-dark mt-1 mb-0">Rp{{ number_format($totalProfit, 0, ',', '.') }}</h3>
                    </div>
                    <div class="bg-light-warning p-3 rounded-circle">
                        <i class="fas fa-chart-line fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Peringatan Sistem ML (Restock Recommendation) -->
    @if (count($rekomendasiRestock) > 0)
        <div class="row">
            <div class="col-12">
                <div class="alert alert-danger border-0 shadow-sm rounded-3">
                    <h5 class="alert-heading font-bold d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle fa-lg me-2"></i> PERINGATAN REORDER POINT (SISTEM AI)
                    </h5>
                    <p class="mb-2">Berdasarkan hasil kalkulasi algoritma <b>Random Forest</b> dan <b>XGBoost</b>,
                        beberapa
                        produk diprediksi akan mengalami kelangkaan stok dalam waktu dekat:</p>
                    <div class="table-responsive bg-white rounded p-2 text-dark">
                        <table class="table table-sm table-hover mb-0 align-middle">
                            <thead>
                                <tr>
                                    <th>Nama Produk</th>
                                    <th>Tanggal Target</th>
                                    <th>Stok Fisik</th>
                                    <th>Estimasi Kebutuhan AI</th>
                                    <th>Disarankan Belanja (Reorder)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rekomendasiRestock as $rec)
                                    <tr>
                                        <td><strong>{{ $rec['produk']->nama }}</strong></td>
                                        <td>{{ $rec['tanggal_prediksi']->format('d M Y') }}</td>
                                        <td><span class="badge bg-secondary">{{ $rec['stok_sekarang'] }}</span></td>
                                        <td><span class="badge bg-warning text-dark">{{ $rec['estimasi_kebutuhan'] }}</span>
                                        </td>
                                        <td><span class="badge bg-danger">+{{ $rec['kekurangan'] }} pcs/kg</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Grafik Utama Prediksi Penjualan -->
    <div class="row">
        <div class="col-12">
            <div class="white-box">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h4 class="font-bold text-dark m-0">
                            Proyeksi Tren Penjualan {{ $selectedProduk ? '(' . $selectedProduk->nama . ')' : 'Toko (Keseluruhan)' }}
                        </h4>
                        <small class="text-muted">Perbandingan Hasil Model Random Forest vs XGBoost</small>
                    </div>
                    <form method="GET" action="{{ route('admin') }}" class="m-0">
                        <select name="produk_id" id="filterProdukSelect" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="" {{ empty($selectedProdukId) ? 'selected' : '' }}>Semua</option>
                            @foreach ($produks as $p)
                                <option value="{{ $p->id }}" {{ (string)$selectedProdukId === (string)$p->id ? 'selected' : '' }}>
                                    {{ $p->nama }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
                <hr>

                @if (count($chartLabels) > 0)
                    <div class="chart-container" style="position: relative; height:360px; width:100%">
                        <canvas id="overviewChart"></canvas>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-chart-area fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada data agregasi prediksi yang di-generate.</h5>
                        <p class="text-muted">Jalankan proses pelatihan model Python AI untuk memunculkan tren grafik.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Row untuk Chart Kesehatan Stok & Kontribusi Kategori -->
    <div class="row">
        <!-- Kesehatan Stok (Doughnut Chart) -->
        <div class="col-md-6 mb-3 mb-md-0">
            <div class="white-box" style="height: 100%;">
                <h4 class="font-bold text-dark mb-1">Status Kesehatan Stok Barang</h4>
                <small class="text-muted d-block mb-3">Pemantauan persentase kondisi stok seluruh produk saat ini</small>
                <hr>
                <div style="position: relative; height: 280px; width: 100%;">
                    <canvas id="stockHealthChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Kontribusi Penjualan per Kategori (Pie Chart) -->
        <div class="col-md-6">
            <div class="white-box" style="height: 100%;">
                <h4 class="font-bold text-dark mb-1">Kontribusi Omset per Kategori</h4>
                <small class="text-muted d-block mb-3">Distribusi total penjualan berdasarkan kategori produk</small>
                <hr>
                @if (count($catData) > 0)
                    <div style="position: relative; height: 280px; width: 100%;">
                        <canvas id="categorySalesChart"></canvas>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-percentage fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada data penjualan tercatat.</h5>
                        <p class="text-muted">Lakukan transaksi penjualan terlebih dahulu untuk melihat grafik kontribusi.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Tabel Monitoring Stok Kritis -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="white-box">
                <h4 class="font-bold text-dark mb-3">
                    <i class="fas fa-boxes text-danger me-2"></i> Daftar Produk dalam Status Stok Kritis (<= Batas Minimal)
                        </h4>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Produk</th>
                                        <th>Kategori</th>
                                        <th>Harga Jual</th>
                                        <th>Stok Saat Ini</th>
                                        <th>Batas Minimal</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($stokKritis as $p)
                                        <tr>
                                            <td><strong>{{ $p->nama }}</strong></td>
                                            <td>{{ $p->kategori ? $p->kategori->nama : 'Tanpa Kategori' }}</td>
                                            <td>Rp{{ number_format($p->hargajual, 0, ',', '.') }}</td>
                                            <td><strong class="text-danger">{{ $p->stok }}</strong></td>
                                            <td>{{ $p->stok_minimal }}</td>
                                            <td>
                                                <span class="badge bg-danger text-white">
                                                    <i class="fas fa-exclamation-circle"></i> Kritis
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.produk.show', $p->id) }}"
                                                    class="btn btn-info btn-sm text-white">
                                                    <i class="fas fa-eye"></i> Detail & Prediksi
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-success py-3">
                                                <i class="fas fa-check-circle me-1"></i> Seluruh stok produk saat ini dalam
                                                kondisi aman.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <!-- Script Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if (typeof $ !== 'undefined' && $.fn.select2) {
                $('#filterProdukSelect').select2({
                    width: '280px'
                });
            }

            const labels = {!! json_encode($chartLabels) !!};
            const dataRF = {!! json_encode($chartDataRF) !!};
            const dataXGB = {!! json_encode($chartDataXGB) !!};

            if (labels.length > 0) {
                const ctx = document.getElementById('overviewChart').getContext('2d');
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                                label: 'Prediksi Agregat Random Forest',
                                data: dataRF,
                                borderColor: '#28a745',
                                backgroundColor: 'rgba(40, 167, 69, 0.08)',
                                borderWidth: 3,
                                fill: true,
                                tension: 0.3
                            },
                            {
                                label: 'Prediksi Agregat XGBoost',
                                data: dataXGB,
                                borderColor: '#007bff',
                                backgroundColor: 'rgba(0, 123, 255, 0.08)',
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
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Total Estimasi Unit Terjual'
                                }
                            }
                        }
                    }
                });
            }

            // 2. Chart Kesehatan Stok (Doughnut Chart)
            const ctxStock = document.getElementById('stockHealthChart').getContext('2d');
            new Chart(ctxStock, {
                type: 'doughnut',
                data: {
                    labels: ['Aman', 'Kritis', 'Habis'],
                    datasets: [{
                        data: [
                            {{ $stokAmanCount }},
                            {{ $stokKritisCount }},
                            {{ $stokHabisCount }}
                        ],
                        backgroundColor: ['#28a745', '#ffc107', '#dc3545'],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            // 3. Chart Kontribusi Omset Kategori (Pie Chart)
            const catLabels = {!! json_encode($catLabels) !!};
            const catData = {!! json_encode($catData) !!};

            if (catLabels.length > 0) {
                const ctxCat = document.getElementById('categorySalesChart').getContext('2d');
                new Chart(ctxCat, {
                    type: 'pie',
                    data: {
                        labels: catLabels,
                        datasets: [{
                            data: catData,
                            backgroundColor: [
                                '#007bff', '#28a745', '#17a2b8', '#ffc107', '#dc3545',
                                '#6610f2', '#e83e8c', '#fd7e14', '#20c997', '#6c757d'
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
                                        if (label) {
                                            label += ': ';
                                        }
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
