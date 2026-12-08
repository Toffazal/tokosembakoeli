@extends('admin.template')

@section('content')
    <div class="row">

        <!-- Informasi Pipeline & Konfigurasi Model -->
        <div class="col-lg-12">
            <div class="card border-0 shadow-sm rounded-3 bg-white p-4">
                <h4 class="font-bold text-dark mb-3 d-flex align-items-center">
                    <i class="fas fa-cogs text-secondary me-2"></i> Konfigurasi Pipeline &amp; Fitur Model
                </h4>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 bg-light h-100">
                            <h6 class="font-bold text-primary mb-2">
                                <i class="fas fa-network-wired me-1"></i> Koneksi Python ML Engine
                            </h6>
                            <p class="text-muted text-sm mb-2">
                                Endpoint Flask/FastAPI yang bertugas mengeksekusi proses training dan batch inference.
                            </p>
                            <span class="badge bg-white text-dark border px-2 py-1">
                                <i class="fas fa-link me-1 text-muted"></i> {{ $apiStatus['url'] ?: 'Belum diatur' }}
                            </span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 bg-light h-100">
                            <h6 class="font-bold text-info mb-2">
                                <i class="fas fa-calendar-alt me-1"></i> Fitur Waktu &amp; Hari Libur
                            </h6>
                            <p class="text-muted text-sm mb-2">
                                Fitur kalender yang dipelajari model untuk menangkap lonjakan penjualan sembako:
                            </p>
                            <div class="d-flex flex-wrap gap-1">
                                <span class="badge bg-white text-dark border">Kategori Sembako</span>
                                <span class="badge bg-white text-dark border">Hari dlm Seminggu</span>
                                <span class="badge bg-white text-dark border">Akhir Pekan</span>
                                <span class="badge bg-white text-dark border">Tanggal Gajian</span>
                                <span class="badge bg-white text-dark border">Libur Nasional</span>
                                <span class="badge bg-white text-dark border">Ramadhan</span>
                                <span class="badge bg-white text-dark border">Idul Fitri</span>
                                <span class="badge bg-white text-dark border">Idul Adha</span>
                                <span class="badge bg-white text-dark border">Tahun Baru</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 bg-light h-100">
                            <h6 class="font-bold text-success mb-2">
                                <i class="fas fa-history me-1"></i> Jadwal Otomatisasi (Cron Job)
                            </h6>
                            <p class="text-muted text-sm mb-2">
                                Model dilatih ulang otomatis setiap hari untuk memperbarui pola dengan data transaksi
                                terbaru.
                            </p>
                            <span class="badge bg-light-success text-success border border-success px-2 py-1">
                                <i class="far fa-check-circle me-1"></i> Terjadwal: Setiap Hari Pukul
                                {{ $website->jadwal_training ?? '00:00' }} WIB
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kiri: Kontrol Training Manual & Mini Stats -->
        <div class="col-lg-6 col-12 mb-4">
            <div class="white-box h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="box-title m-0">
                            <i class="fas fa-play-circle text-primary me-2"></i> Eksekusi Training Model Manual
                        </h4>
                        <span id="trainingStatusBadge"
                            class="badge {{ $isRunning ? 'bg-warning text-dark' : ($cooldownRemaining > 0 ? 'bg-secondary text-white' : 'bg-success text-white') }} px-2 py-1">
                            {{ $isRunning ? 'Sedang Berjalan' : ($cooldownRemaining > 0 ? 'Cooldown' : 'Siap') }}
                        </span>
                    </div>

                    <p class="text-muted text-sm mb-3">
                        Picu proses pelatihan ulang model Machine Learning secara <em>on-demand</em> menggunakan data
                        transaksi terbaru.
                    </p>

                    <!-- Alert Cooldown -->
                    <div id="cooldownAlert"
                        class="alert alert-warning d-flex align-items-center py-2 px-3 mb-3 {{ $cooldownRemaining > 0 ? '' : 'd-none' }}">
                        <i class="fas fa-hourglass-half me-2 fa-lg"></i>
                        <div>
                            <small class="d-block font-bold">Cooldown Aktif (10 Menit):</small>
                            <small>Harap tunggu <span id="cooldownTimer" class="font-bold text-dark">--:--</span> sebelum
                                training berikutnya.</small>
                        </div>
                    </div>

                    <!-- Tombol Eksekusi -->
                    <div class="d-grid gap-2 mb-4">
                        <button type="button" id="btnRunTraining"
                            class="btn btn-primary btn-lg font-bold py-3 shadow-sm d-flex align-items-center justify-content-center"
                            {{ $isRunning || $cooldownRemaining > 0 ? 'disabled' : '' }}>
                            <span id="btnIcon" class="me-2">
                                @if ($isRunning)
                                    <i class="fas fa-spinner fa-spin"></i>
                                @else
                                    <i class="fas fa-play"></i>
                                @endif
                            </span>
                            <span
                                id="btnText">{{ $isRunning ? 'Training Sedang Berjalan...' : ($cooldownRemaining > 0 ? 'Sedang Cooldown' : 'Mulai Training Sekarang') }}</span>
                        </button>
                    </div>
                </div>

                <!-- Statistik Singkat Hasil Training Terakhir -->
                <div class="border rounded-3 p-3 bg-light mt-auto">
                    <h6 class="font-bold text-dark mb-2 d-flex align-items-center">
                        <i class="fas fa-chart-pie text-success me-2"></i> Hasil Sesi Training Terakhir
                    </h6>
                    <div class="row g-2 text-sm">
                        <div class="col-6">
                            <small class="text-muted d-block">Kode Sesi:</small>
                            <strong id="statLastKode" class="text-dark">{{ $latestTraining->kode_training ?? '-' }}</strong>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Durasi Eksekusi:</small>
                            <strong id="statLastDurasi"
                                class="text-dark">{{ $latestTraining && $latestTraining->durasi_detik !== null ? $latestTraining->durasi_detik . 's' : '-' }}</strong>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">MAE (RF / XGB):</small>
                            <strong id="statLastMae" class="text-dark">
                                <span
                                    class="text-success">{{ $latestTraining && $latestTraining->mae_rf !== null ? number_format($latestTraining->mae_rf, 3) : '-' }}</span>
                                /
                                <span
                                    class="text-warning">{{ $latestTraining && $latestTraining->mae_xgb !== null ? number_format($latestTraining->mae_xgb, 3) : '-' }}</span>
                            </strong>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Model Terbaik:</small>
                            <span id="statLastModel" class="badge bg-light-success text-success border">
                                {{ $latestTraining->model_terbaik ?? '-' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Terminal Console Log Real-time -->
        <div class="col-lg-6 col-12 mb-4">
            <div class="card border-0 shadow-sm rounded-3 h-100 overflow-hidden" style="background-color: #12131c;">
                <!-- Terminal Header -->
                <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom border-dark"
                    style="background-color: #1a1b26;">
                    <div class="d-flex align-items-center gap-2">
                        <span class="rounded-circle d-inline-block"
                            style="width: 11px; height: 11px; background-color: #ff5f56;"></span>
                        <span class="rounded-circle d-inline-block"
                            style="width: 11px; height: 11px; background-color: #ffbd2e;"></span>
                        <span class="rounded-circle d-inline-block"
                            style="width: 11px; height: 11px; background-color: #27c93f;"></span>
                        <span class="text-muted ms-2 font-monospace text-xs">console@ml-engine: ~</span>
                    </div>
                    <button type="button" id="btnClearTerminal"
                        class="btn btn-link btn-sm text-secondary text-decoration-none py-0 px-1 text-xs">
                        <i class="fas fa-trash-alt me-1"></i> Clear Log
                    </button>
                </div>

                <!-- Terminal Body Logs -->
                <div id="terminalBody" class="p-3 font-monospace text-xs overflow-auto"
                    style="height: 330px; background-color: #12131c; color: #a9b1d6; line-height: 1.6;">
                    <div class="text-secondary">[SYSTEM] Terminal Machine Learning Engine siap.</div>
                    <div class="text-secondary">[SYSTEM] Klik "Mulai Training Sekarang" untuk melatih model Random Forest
                        &amp; XGBoost.</div>
                </div>
            </div>
        </div>

        <!-- Ringkasan Dataset Penelitian & Skema Split Anti-Data Leakage -->
        <div class="col-lg-6 col-12 mb-4">
            <div class="white-box h-100">
                <h4 class="box-title mb-3">
                    <i class="fas fa-database text-info me-2"></i> Ringkasan Dataset &amp; Skema Split Data
                </h4>
                <div class="row g-2 mb-3 text-sm">
                    <div class="col-6">
                        <div class="p-2 border rounded bg-light">
                            <small class="text-muted d-block">Rentang Waktu Data</small>
                            <strong class="text-dark">{{ $datasetStats['tanggal_awal'] }} s/d
                                {{ $datasetStats['tanggal_akhir'] }}</strong>
                            <small class="d-block text-info">{{ $datasetStats['rentang_hari'] }} hari historis</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 border rounded bg-light">
                            <small class="text-muted d-block">Volume Transaksi &amp; Produk</small>
                            <strong class="text-dark">{{ number_format($datasetStats['total_transaksi']) }}
                                Transaksi</strong>
                            <small class="d-block text-success">{{ number_format($datasetStats['total_produk']) }} Produk
                                ({{ $datasetStats['total_kategori'] }} Kategori)</small>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <small class="text-muted font-bold d-block mb-1">Kategori &amp; Jenis Produk Sembako:</small>
                    @if (count($datasetStats['daftar_kategori']) > 0)
                        <div class="d-flex flex-wrap gap-1 mb-1">
                            @foreach ($datasetStats['daftar_kategori'] as $kat)
                                <span class="badge bg-light-primary text-primary border">{{ $kat }}</span>
                            @endforeach
                        </div>
                    @endif
                    @if (count($datasetStats['contoh_produk']) > 0)
                        <small class="text-muted">Contoh item: {{ implode(', ', $datasetStats['contoh_produk']) }}</small>
                    @else
                        <small class="text-muted">Belum ada data produk.</small>
                    @endif
                </div>

                @php $splitInfo = $mlAnalytics['split_info'] ?? null; @endphp
                <div class="p-3 border rounded bg-light">
                    <h6 class="font-bold text-dark mb-1 text-sm">
                        <i class="fas fa-shield-alt text-success me-1"></i> Skema Validasi Deret Waktu (Anti Data Leakage)
                    </h6>
                    <p class="text-xs text-muted mb-2" id="splitSchemeText">
                        {{ $splitInfo['scheme'] ?? 'Chronological Time-Series Split (80% Data Awal Train : 20% Data Terbaru Test)' }}
                    </p>
                    <div class="row g-2 text-xs">
                        <div class="col-6">
                            <span class="badge bg-primary text-white">Train (80%)</span>
                            <strong class="ms-1 text-dark" id="splitTrainRows">{{ $splitInfo['train_rows'] ?? '-' }}
                                baris</strong>
                            <div class="text-muted" id="splitTrainDates">
                                {{ isset($splitInfo['train_date_start']) ? $splitInfo['train_date_start'] . ' s/d ' . $splitInfo['train_date_end'] : '-' }}
                            </div>
                        </div>
                        <div class="col-6">
                            <span class="badge bg-success text-white">Test (20%)</span>
                            <strong class="ms-1 text-dark" id="splitTestRows">{{ $splitInfo['test_rows'] ?? '-' }}
                                baris</strong>
                            <div class="text-muted" id="splitTestDates">
                                {{ isset($splitInfo['test_date_start']) ? $splitInfo['test_date_start'] . ' s/d ' . $splitInfo['test_date_end'] : '-' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Perbandingan Kecepatan Metode & Analisis Faktor Kalender -->
        <div class="col-lg-6 col-12 mb-4">
            <div class="white-box h-100">
                <h4 class="box-title mb-3">
                    <i class="fas fa-tachometer-alt text-warning me-2"></i> Efisiensi Metode &amp; Pengaruh Kalender
                </h4>

                @php $tTime = $mlAnalytics['training_time'] ?? null; @endphp
                <div class="table-responsive mb-3">
                    <table class="table table-sm table-bordered text-center align-middle mb-0 text-sm">
                        <thead class="table-light">
                            <tr>
                                <th class="text-start ps-2">Metode</th>
                                <th>MAE (Test)</th>
                                <th>Waktu Training</th>
                                <th>Ukuran Model</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-start ps-2 font-bold text-success">Random Forest</td>
                                <td id="compMaeRf">
                                    {{ $latestTraining && $latestTraining->mae_rf !== null ? number_format($latestTraining->mae_rf, 4) : '-' }}
                                </td>
                                <td id="compTimeRf" class="font-bold">
                                    {{ isset($tTime['rf_seconds']) ? $tTime['rf_seconds'] . 's' : '-' }}</td>
                                <td id="compSizeRf">
                                    {{ isset($tTime['rf_model_size_kb']) ? $tTime['rf_model_size_kb'] . ' KB' : '-' }}</td>
                            </tr>
                            <tr>
                                <td class="text-start ps-2 font-bold text-warning">XGBoost</td>
                                <td id="compMaeXgb">
                                    {{ $latestTraining && $latestTraining->mae_xgb !== null ? number_format($latestTraining->mae_xgb, 4) : '-' }}
                                </td>
                                <td id="compTimeXgb" class="font-bold">
                                    {{ isset($tTime['xgb_seconds']) ? $tTime['xgb_seconds'] . 's' : '-' }}</td>
                                <td id="compSizeXgb">
                                    {{ isset($tTime['xgb_model_size_kb']) ? $tTime['xgb_model_size_kb'] . ' KB' : '-' }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <h6 class="font-bold text-dark mb-2 text-sm">
                    <i class="fas fa-calendar-check text-primary me-1"></i> Dampak Faktor Kalender Terhadap Rata-Rata
                    Omset/Transaksi
                </h6>
                <div class="table-responsive">
                    <table class="table table-sm table-striped align-middle mb-0 text-xs">
                        <thead>
                            <tr>
                                <th>Kondisi Kalender</th>
                                <th class="text-center">Jml Transaksi</th>
                                <th class="text-end">Rata-rata Omset</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Akhir Pekan (Sabtu/Minggu) vs Hari Kerja</td>
                                <td class="text-center">{{ $calendarStats['weekend']['jumlah_transaksi'] }} vs
                                    {{ $calendarStats['weekday']['jumlah_transaksi'] }}</td>
                                <td class="text-end">
                                    Rp{{ number_format($calendarStats['weekend']['rata_omset'], 0, ',', '.') }} vs
                                    Rp{{ number_format($calendarStats['weekday']['rata_omset'], 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td>Tanggal Gajian (1-5 &amp; 25-31) vs Non-Gajian</td>
                                <td class="text-center">{{ $calendarStats['gajian']['jumlah_transaksi'] }} vs
                                    {{ $calendarStats['non_gajian']['jumlah_transaksi'] }}</td>
                                <td class="text-end">
                                    Rp{{ number_format($calendarStats['gajian']['rata_omset'], 0, ',', '.') }} vs
                                    Rp{{ number_format($calendarStats['non_gajian']['rata_omset'], 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td>Musim Ramadhan / Hari Besar vs Hari Biasa</td>
                                <td class="text-center">{{ $calendarStats['hari_besar']['jumlah_transaksi'] }} vs
                                    {{ $calendarStats['hari_biasa']['jumlah_transaksi'] }}</td>
                                <td class="text-end">
                                    Rp{{ number_format($calendarStats['hari_besar']['rata_omset'], 0, ',', '.') }} vs
                                    Rp{{ number_format($calendarStats['hari_biasa']['rata_omset'], 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Grafik Feature Importance (Random Forest vs XGBoost) -->
        <div class="col-12">
            <div class="white-box">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h3 class="box-title m-0">
                            <i class="fas fa-chart-bar text-primary me-2"></i> Grafik Fitur yang Paling Memengaruhi
                            Penjualan (Feature Importance)
                        </h3>
                        <small class="text-muted">Perbandingan bobot pengaruh (%) masing-masing fitur pada Random Forest
                            dan XGBoost</small>
                    </div>
                </div>
                <div id="featureImportanceEmpty"
                    class="text-center py-4 text-muted {{ count($mlAnalytics['feature_importance']) > 0 ? 'd-none' : '' }}">
                    <i class="fas fa-chart-bar fa-2x mb-2"></i>
                    <p class="mb-0 text-sm">Jalankan proses training model untuk menghasilkan grafik Feature Importance
                        terbaru.</p>
                </div>
                <div id="featureImportanceContainer"
                    class="{{ count($mlAnalytics['feature_importance']) > 0 ? '' : 'd-none' }}"
                    style="position: relative; height: 620px; width: 100%;">
                    <canvas id="featureImportanceChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Tabel Riwayat Sesi Training -->
        <div class="col-12 mb-4">
            <div class="white-box">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="box-title m-0">
                        <i class="fas fa-history text-primary me-2"></i> Log &amp; Riwayat Training Model
                    </h3>
                    <span class="badge bg-light text-muted border px-2 py-1">
                        Total {{ number_format($riwayatTrainingList->total()) }} Sesi Training
                    </span>
                </div>

                <div class="table-responsive">
                    <table id="dataTables" class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th>Sesi Training</th>
                                <th class="text-center">Pemicu</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Model Terbaik</th>
                                <th class="text-center" style="width: 100px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($riwayatTrainingList as $index => $rw)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <span class="font-bold text-dark d-block">{{ $rw->kode_training }}</span>
                                        <small class="text-muted">
                                            <i class="far fa-calendar-alt me-1"></i>
                                            {{ \Carbon\Carbon::parse($rw->waktu_mulai)->translatedFormat('d M Y H:i:s') }}
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        @if ($rw->tipe_pemicu === 'otomatis')
                                            <span class="badge bg-light-info text-info border">
                                                <i class="fas fa-robot me-1"></i> Otomatis
                                            </span>
                                        @else
                                            <span class="badge bg-light-primary text-primary border">
                                                <i class="fas fa-user-cog me-1"></i> Manual
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($rw->status === 'success')
                                            <span class="badge bg-success text-white px-2 py-1">
                                                <i class="fas fa-check-circle me-1"></i> Sukses
                                            </span>
                                        @elseif ($rw->status === 'running')
                                            <span class="badge bg-warning text-dark px-2 py-1">
                                                <i class="fas fa-spinner fa-spin me-1"></i> Berjalan
                                            </span>
                                        @elseif ($rw->status === 'failed')
                                            <span class="badge bg-danger text-white px-2 py-1"
                                                title="{{ $rw->pesan_error }}">
                                                <i class="fas fa-times-circle me-1"></i> Gagal
                                            </span>
                                        @else
                                            <span class="badge bg-secondary text-white px-2 py-1">
                                                {{ ucfirst($rw->status) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($rw->model_terbaik)
                                            <span class="badge bg-light-success text-success border font-bold">
                                                <i class="fas fa-award me-1"></i> {{ $rw->model_terbaik }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-sm btn-outline-info btn-detail-training"
                                            data-kode="{{ $rw->kode_training }}"
                                            data-pemicu="{{ $rw->tipe_pemicu === 'otomatis' ? 'Sistem Cron (Otomatis)' : 'Manual (' . ($rw->user ? $rw->user->name : 'Admin') . ')' }}"
                                            data-status="{{ $rw->status }}"
                                            data-waktumulai="{{ \Carbon\Carbon::parse($rw->waktu_mulai)->translatedFormat('d M Y H:i:s') }}"
                                            data-waktuselesai="{{ $rw->waktu_selesai ? \Carbon\Carbon::parse($rw->waktu_selesai)->translatedFormat('d M Y H:i:s') : '-' }}"
                                            data-durasi="{{ $rw->durasi_detik !== null ? $rw->durasi_detik . ' detik' : '-' }}"
                                            data-transaksi="{{ number_format($rw->total_transaksi) }}"
                                            data-produk="{{ number_format($rw->total_produk) }}"
                                            data-tanggalawal="{{ $rw->tanggal_data_awal ? \Carbon\Carbon::parse($rw->tanggal_data_awal)->translatedFormat('d M Y') : '-' }}"
                                            data-tanggalakhir="{{ $rw->tanggal_data_akhir ? \Carbon\Carbon::parse($rw->tanggal_data_akhir)->translatedFormat('d M Y') : '-' }}"
                                            data-maerf="{{ $rw->mae_rf !== null ? number_format($rw->mae_rf, 4) : '-' }}"
                                            data-rmserf="{{ $rw->rmse_rf !== null ? number_format($rw->rmse_rf, 4) : '-' }}"
                                            data-r2rf="{{ $rw->r2_rf !== null ? number_format($rw->r2_rf, 4) : '-' }}"
                                            data-maexgb="{{ $rw->mae_xgb !== null ? number_format($rw->mae_xgb, 4) : '-' }}"
                                            data-rmsexgb="{{ $rw->rmse_xgb !== null ? number_format($rw->rmse_xgb, 4) : '-' }}"
                                            data-r2xgb="{{ $rw->r2_xgb !== null ? number_format($rw->r2_xgb, 4) : '-' }}"
                                            data-modelterbaik="{{ $rw->model_terbaik ?? '-' }}"
                                            data-error="{{ $rw->pesan_error ?? '' }}"
                                            data-params='@json($rw->parameters_payload)'
                                            data-metrics='@json($rw->metrics_payload)'
                                            data-prediksi='@json($rw->prediksi_payload)' data-bs-toggle="modal"
                                            data-bs-target="#detailTrainingModal" title="Lihat Detail Lengkap">
                                            <i class="fas fa-eye me-1"></i> Detail
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    <!-- Modal Detail Training Lengkap (Di Luar Looping) -->
    <div class="modal fade text-start" id="detailTrainingModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title font-bold text-dark">
                        <i class="fas fa-info-circle text-primary me-2"></i> Detail Sesi Training: <span id="mKode"
                            class="text-primary font-bold"></span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Alert Error jika status Gagal -->
                    <div id="mErrorSection" class="alert alert-danger mb-3 d-none">
                        <strong><i class="fas fa-exclamation-triangle me-1"></i> Pesan Kegagalan:</strong>
                        <div id="mErrorText" class="mt-1"></div>
                    </div>

                    <!-- 1. Ringkasan Eksekusi & Dataset -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light h-100">
                                <h6 class="font-bold text-dark mb-3 border-bottom pb-2">
                                    <i class="fas fa-clock text-primary me-1"></i> Informasi Eksekusi
                                </h6>
                                <table class="table table-sm table-borderless mb-0 text-sm">
                                    <tr>
                                        <td class="text-muted" style="width: 120px;">Status</td>
                                        <td>: <span id="mStatusBadge" class="badge"></span></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Pemicu</td>
                                        <td>: <strong id="mPemicu"></strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Waktu Mulai</td>
                                        <td>: <span id="mWaktuMulai"></span></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Waktu Selesai</td>
                                        <td>: <span id="mWaktuSelesai"></span></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Durasi Total</td>
                                        <td>: <span id="mDurasi" class="font-bold text-primary"></span></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light h-100">
                                <h6 class="font-bold text-dark mb-3 border-bottom pb-2">
                                    <i class="fas fa-database text-info me-1"></i> Dataset Training
                                </h6>
                                <table class="table table-sm table-borderless mb-0 text-sm">
                                    <tr>
                                        <td class="text-muted" style="width: 130px;">Total Transaksi</td>
                                        <td>: <strong id="mTotalTransaksi" class="text-dark"></strong> data</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Total Produk</td>
                                        <td>: <strong id="mTotalProduk" class="text-dark"></strong> produk</td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Data Terawal</td>
                                        <td>: <span id="mTanggalAwal"></span></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Data Terakhir</td>
                                        <td>: <span id="mTanggalAkhir"></span></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Model Terbaik</td>
                                        <td>: <span id="mModelTerbaik"
                                                class="badge bg-light-success text-success border"></span></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Perbandingan Metrik Evaluasi Model (Fokus MAE) -->
                    <div class="card border mb-3">
                        <div class="card-header bg-white py-2 d-flex justify-content-between align-items-center">
                            <h6 class="font-bold text-dark m-0">
                                <i class="fas fa-chart-line text-success me-1"></i> Perbandingan Skor MAE (Mean Absolute
                                Error)
                            </h6>
                            <span class="text-xs text-muted">*Semakin kecil nilai MAE, semakin akurat</span>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered text-center align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-start ps-3">Algoritma</th>
                                            <th>Nilai MAE</th>
                                            <th>Status Evaluasi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="font-bold text-start ps-3 text-success">
                                                <i class="fas fa-tree me-1"></i> Random Forest
                                            </td>
                                            <td id="mMaeRf" class="font-bold"></td>
                                            <td id="mStatusRf"></td>
                                        </tr>
                                        <tr>
                                            <td class="font-bold text-start ps-3 text-warning">
                                                <i class="fas fa-bolt me-1"></i> XGBoost
                                            </td>
                                            <td id="mMaeXgb" class="font-bold"></td>
                                            <td id="mStatusXgb"></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- 3. Detail Data / Payload JSON -->
                    <div class="accordion" id="accordionPayload">
                        <div class="accordion-item border rounded mb-2" id="mMetricsAccordion">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed py-2 text-sm font-bold" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapseMetrics">
                                    <i class="fas fa-code text-info me-2"></i> Raw Metrics &amp; Evaluasi Payload (JSON)
                                </button>
                            </h2>
                            <div id="collapseMetrics" class="accordion-collapse collapse"
                                data-bs-parent="#accordionPayload">
                                <div class="accordion-body p-2">
                                    <pre class="bg-light p-3 rounded border text-xs m-0" style="max-height: 200px; overflow-y: auto;"><code id="mMetricsJson"></code></pre>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border rounded mb-2" id="mPrediksiAccordion">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed py-2 text-sm font-bold" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#collapsePrediksi">
                                    <i class="fas fa-table text-success me-2"></i> Prediksi Snapshot Payload (JSON)
                                </button>
                            </h2>
                            <div id="collapsePrediksi" class="accordion-collapse collapse"
                                data-bs-parent="#accordionPayload">
                                <div class="accordion-body p-2">
                                    <pre class="bg-light p-3 rounded border text-xs m-0" style="max-height: 200px; overflow-y: auto;"><code id="mPrediksiJson"></code></pre>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script type="text/javascript">
        window.TrainingConfig = {
            isRunning: {{ $isRunning ? 'true' : 'false' }},
            cooldownRemaining: {{ $cooldownRemaining }},
            runUrl: "{{ route('admin.training.run') }}",
            statusUrl: "{{ route('admin.training.status') }}",
            csrfToken: "{{ csrf_token() }}",
            featureImportance: @json($mlAnalytics['feature_importance'] ?? [])
        };
    </script>
    <script src="{{ asset('js/training-model.js') }}"></script>
@endpush
