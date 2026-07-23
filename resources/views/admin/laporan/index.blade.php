@extends('admin.template')

@section('content')
    <div class="row">
        <div class="col-12">

            <button type="button" class="btn btn-info btn-sm text-white float-end" onclick="printDiv('laporan')">
                <i class="fas fa-file-import me-1"></i> Cetak Laporan
            </button>

            <div class="white-box" id="laporan">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h3 class="box-title m-0"><i class="fas fa-file-invoice-dollar text-primary me-2"></i> Laporan Rekap
                        Penjualan Harian</h3>
                </div>

                <!-- Form Filter Waktu (DateRangePicker) -->
                <form action="" method="get" id="filter-form" class="mb-4">
                    <div class="row align-items-end g-2">
                        <div class="col-12 col-md-5 col-lg-4">
                            <label class="form-label text-muted mb-1 text-xs">Periode Laporan</label>
                            <div id="reportrange"
                                style="background: #fff; cursor: pointer; padding: 7px 12px; border: 1px solid #ced4da; border-radius: 4px;"
                                class="d-flex align-items-center justify-content-between shadow-xs">
                                <div>
                                    <i class="fa fa-calendar me-2 text-muted"></i>
                                    <span></span>
                                </div>
                                <i class="fa fa-caret-down text-muted"></i>
                            </div>
                            <input type="hidden" name="awal" id="start_date" value="{{ $awal }}">
                            <input type="hidden" name="akhir" id="end_date" value="{{ $akhir }}">
                        </div>

                        @if (request()->has('awal') && request()->get('awal') != \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d'))
                            <div class="col-auto">
                                <a href="{{ route('admin.laporan.index') }}" class="btn btn-outline-secondary btn-sm"
                                    title="Reset Filter">
                                    <i class="fas fa-sync-alt me-1"></i> Reset
                                </a>
                            </div>
                        @endif
                    </div>
                </form>

                <!-- Cards Ringkasan Total Rekapitulasi -->
                <div class="row mb-4">
                    <div class="col-md-3 col-sm-6 mb-3 mb-md-0">
                        <div class="p-3 border rounded bg-light">
                            <small class="text-muted text-uppercase font-bold d-block mb-1">Total Pendapatan (Omset)</small>
                            <h3 class="font-bold text-success m-0">Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3 mb-md-0">
                        <div class="p-3 border rounded bg-light">
                            <small class="text-muted text-uppercase font-bold d-block mb-1">Total Keuntungan Bersih</small>
                            <h3 class="font-bold text-primary m-0">Rp{{ number_format($totalKeuntungan, 0, ',', '.') }}</h3>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-3 mb-sm-0">
                        <div class="p-3 border rounded bg-light">
                            <small class="text-muted text-uppercase font-bold d-block mb-1">Total Barang Terjual</small>
                            <h3 class="font-bold text-dark m-0">{{ number_format($totalBarangTerjual, 2, ',', '.') }} <small
                                    class="fs-6 text-muted font-normal">pcs/kg</small></h3>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="p-3 border rounded bg-light">
                            <small class="text-muted text-uppercase font-bold d-block mb-1">Total Transaksi</small>
                            <h3 class="font-bold text-info m-0">{{ number_format($totalTransaksiCount, 0, ',', '.') }}
                                <small class="fs-6 text-muted font-normal">transaksi</small>
                            </h3>
                        </div>
                    </div>
                </div>

                <!-- Tabel Data Rekapitulasi Per Hari -->
                <div class="table-responsive">
                    <table id="dataTables" class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr>
                                <th style="width: 5%">No</th>
                                <th>Hari & Tanggal</th>
                                <th>Jumlah Transaksi</th>
                                <th>Barang Terjual</th>
                                <th>Total Omset (Pendapatan)</th>
                                <th>Keuntungan Bersih</th>
                                <th style="width: 10%" class="text-center no-print">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rekapPenjualan as $r)
                                <tr>
                                    <td>{{ $loop->iteration }}.</td>
                                    <td>
                                        <strong>{{ $r->nama_hari }},
                                            {{ \Carbon\Carbon::parse($r->tgl)->format('d M Y') }}</strong>
                                    </td>
                                    <td><span class="badge bg-info text-white fs-3">{{ $r->total_transaksi }}
                                            Transaksi</span></td>
                                    <td><strong>{{ number_format($r->total_items, 2, ',', '.') }}</strong></td>
                                    <td><strong
                                            class="text-success">Rp{{ number_format($r->total_omset, 0, ',', '.') }}</strong>
                                    </td>
                                    <td><strong
                                            class="text-primary">Rp{{ number_format($r->total_keuntungan, 0, ',', '.') }}</strong>
                                    </td>
                                    <td class="text-center no-print">
                                        <a href="{{ route('admin.laporan.show', $r->tgl) }}" class="btn btn-primary btn-sm"
                                            title="Lihat Detail Laporan Tanggal Ini">
                                            <i class="fas fa-eye me-1"></i> Detail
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
@endsection

@section('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            var start = moment("{{ $awal }}");
            var end = moment("{{ $akhir }}");

            function cb(start, end) {
                $('#reportrange span').html(start.format('DD MMMM YYYY') + ' - ' + end.format('DD MMMM YYYY'));
                $('#start_date').val(start.format('YYYY-MM-DD'));
                $('#end_date').val(end.format('YYYY-MM-DD'));
            }

            $('#reportrange').daterangepicker({
                startDate: start,
                endDate: end,
                ranges: {
                    'Hari ini': [moment(), moment()],
                    'Bulan ini': [moment().startOf('month'), moment().endOf('month')],
                    'Bulan Kemarin': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1,
                        'month').endOf('month')],
                    'Tahun ini': [moment().startOf('year'), moment().endOf('year')],
                }
            }, cb);

            cb(start, end);

            // Auto-submit saat DateRangePicker di-apply
            $('#reportrange').on('apply.daterangepicker', function(ev, picker) {
                cb(picker.startDate, picker.endDate);
                $('#filter-form').submit();
            });
        });
    </script>
@endsection
