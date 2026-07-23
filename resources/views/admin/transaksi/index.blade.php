@extends('admin.template')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-start gap-2 mb-2">
                <button type="button" class="btn btn-info btn-sm text-white shadow-xs" data-bs-toggle="modal"
                    data-bs-target="#importExcelModal">
                    <i class="fas fa-file-import me-1"></i> Import Excel
                </button>
                <a href="{{ route('admin.transaksi.export') }}" class="btn btn-success btn-sm text-white shadow-xs">
                    <i class="fas fa-file-export me-1"></i> Export Excel
                </a>
                <a href="{{ route('admin.transaksi.create') }}" class="btn btn-primary btn-sm shadow-xs">
                    <i class="fas fa-plus-circle me-1"></i> Transaksi
                </a>
            </div>
            <div class="white-box">
                <div class="box-title mb-3">Riwayat Transaksi</div>

                <!-- Form Filter Waktu & Musiman (ML) -->
                <form action="" method="get" id="filter-form" class="mb-4">
                    <div class="row align-items-end g-2">
                        <!-- DateRangePicker -->
                        <div class="col-12 col-md-4 col-lg-3">
                            <label class="form-label text-muted mb-1 text-xs">Periode Transaksi</label>
                            <div id="reportrange"
                                style="background: #fff; cursor: pointer; padding: 6px 10px; border: 1px solid #ced4da; border-radius: 4px;"
                                class="d-flex align-items-center justify-content-between">
                                <div>
                                    <i class="fa fa-calendar me-2 text-muted"></i>
                                    <span></span>
                                </div>
                                <i class="fa fa-caret-down text-muted"></i>
                                <input type="hidden" name="awal" id="start_date" value="{{ $awal }}">
                                <input type="hidden" name="akhir" id="end_date" value="{{ $akhir }}">
                            </div>
                        </div>

                        <!-- Filter Musim (Single Select) -->
                        <div class="col-12 col-md-4 col-lg-3">
                            <label for="musim" class="form-label text-muted mb-1 text-xs">Musim</label>
                            <select name="musim" id="musim" class="form-select">
                                <option value="">Semua</option>
                                <option value="weekend" {{ request('musim') === 'weekend' ? 'selected' : '' }}>Weekend
                                </option>
                                <option value="libur_nasional"
                                    {{ request('musim') === 'libur_nasional' ? 'selected' : '' }}>Libur Nasional</option>
                                <option value="ramadhan" {{ request('musim') === 'ramadhan' ? 'selected' : '' }}>Ramadhan
                                </option>
                                <option value="idul_fitri" {{ request('musim') === 'idul_fitri' ? 'selected' : '' }}>Idul
                                    Fitri</option>
                                <option value="idul_adha" {{ request('musim') === 'idul_adha' ? 'selected' : '' }}>Idul Adha
                                </option>
                                <option value="tahun_baru" {{ request('musim') === 'tahun_baru' ? 'selected' : '' }}>Tahun
                                    Baru</option>
                            </select>
                        </div>

                        <!-- Reset Button (Hanya muncul jika ada filter aktif) -->
                        @if (request()->has('awal') || request()->has('musim'))
                            <div class="col-12 col-md-2 col-lg-1.5">
                                <a href="{{ route('admin.transaksi.index') }}" class="btn btn-light w-100 border py-2">
                                    <i class="fas fa-sync-alt me-1"></i> Reset
                                </a>
                            </div>
                        @endif
                    </div>
                </form>

                <div class="table-responsive">
                    <table id="dataTables" class="table align-middle">
                        <thead>
                            <tr>
                                <th style="width: 5%">No</th>
                                <th>Kode Transaksi</th>
                                <th>Tanggal</th>
                                <th>Total Belanja</th>
                                <th>Keuntungan</th>
                                <th style="width: 15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transaksi as $t)
                                <tr>
                                    <td>{{ $loop->iteration }}.</td>
                                    <td>
                                        <strong>{{ $t->kode_transaksi }}</strong>
                                        {{-- @if ($t->is_weekend)
                                            <span class="badge bg-warning text-dark text-xs ms-1">Weekend</span>
                                        @endif
                                        @if ($t->is_libur_nasional)
                                            <span class="badge bg-danger text-white text-xs ms-1">Libur</span>
                                        @endif --}}
                                    </td>
                                    <td>{{ $t->tanggal->format('d M Y') }}</td>
                                    <td><strong class="text-success">Rp{{ number_format($t->total, 0, ',', '.') }}</strong>
                                    </td>
                                    <td><span
                                            class="text-primary font-bold">Rp{{ number_format($t->keuntungan, 0, ',', '.') }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.transaksi.show', $t->id) }}"
                                            class="btn btn-info btn-sm text-white" title="Struk/Detail">
                                            <i class="fas fa-print"></i>
                                        </a>
                                        <a href="{{ route('admin.transaksi.edit', $t->id) }}"
                                            class="btn btn-warning btn-sm text-white" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.transaksi.destroy', $t->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus transaksi ini? Stok produk akan dipulihkan.');"
                                                title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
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
                $('#reportrange span').html(start.format('D MMM YYYY') + ' - ' + end.format('D MMM YYYY'));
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
                    'Tahun Kemarin': [moment().subtract(1, 'year').startOf('year'), moment().subtract(1,
                        'year').endOf('year')]
                }
            }, cb);

            cb(start, end);

            // Submit otomatis saat DateRangePicker di-apply
            $('#reportrange').on('apply.daterangepicker', function(ev, picker) {
                cb(picker.startDate, picker.endDate);
                $('#filter-form').submit();
            });

            // Submit otomatis saat pilihan select dirubah
            $('#filter-form select').on('change', function() {
                $('#filter-form').submit();
            });
        });
    </script>
    <!-- Modal Import Excel -->
    <div class="modal fade" id="importExcelModal" tabindex="-1" data-bs-backdrop="static"
        aria-labelledby="importExcelModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="importExcelModalLabel"><i class="fas fa-file-excel text-success me-2"></i>
                        Import Transaksi Excel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.transaksi.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <!-- Info / Guide -->
                        <div class="alert alert-light border text-sm mb-3">
                            <strong>Panduan Import:</strong>
                            <ol class="ps-3 mb-0 mt-1">
                                <li>Unduh file template terlebih dahulu.</li>
                                <li>Isi data transaksi sesuai format kolom.</li>
                                <li>Gunakan format tanggal <code>YYYY-MM-DD</code> (misal: 2026-07-21).</li>
                                <li>Nama produk harus persis sama dengan yang ada di sistem.</li>
                            </ol>
                        </div>

                        <!-- Download Template Button -->
                        <div class="mb-4 text-center">
                            <a href="{{ route('admin.transaksi.importTemplate') }}"
                                class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-download me-1"></i> Unduh Template Excel
                            </a>
                        </div>

                        <!-- Upload File Input -->
                        <div class="mb-3">
                            <label for="file_excel" class="form-label font-bold">File Excel (.xlsx, .xls)</label>
                            <input class="form-control" type="file" id="file_excel" name="file_excel"
                                accept=".xlsx, .xls" required>
                            <small class="text-muted d-block mt-1">Maksimum ukuran file: 5MB</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success text-white">
                            <i class="fas fa-upload me-1"></i> Mulai Import
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
