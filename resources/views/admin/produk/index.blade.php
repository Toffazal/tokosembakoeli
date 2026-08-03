@extends('admin.template')

@section('content')
    <div class="row">
        <div class="col-12 mb-2">
            <div class="d-flex justify-content-start gap-2">
                <button type="button" class="btn btn-info btn-sm text-white shadow-xs" data-bs-toggle="modal"
                    data-bs-target="#importExcelModal">
                    <i class="fas fa-file-import me-1"></i> Import Excel
                </button>
                <a href="{{ route('admin.produk.export') }}" class="btn btn-success btn-sm text-white shadow-xs">
                    <i class="fas fa-file-export me-1"></i> Export Excel
                </a>
                <a href="#tambahStok" type="button" data-bs-toggle="modal" class="btn btn-warning btn-sm shadow-xs">
                    <i class="fas fa-boxes me-1"></i> + Stok
                </a>
                <a href="{{ route('admin.produk.create') }}" class="btn btn-primary btn-sm shadow-xs">
                    <i class="fas fa-plus-circle me-1"></i> + Produk
                </a>
            </div>
        </div>
        <div class="col-12">
            <div class="white-box">
                <div class="box-title mb-3">Daftar Produk</div>

                <div class="table-responsive">
                    <table id="dataTables" class="table text-nowrap">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($produk as $p)
                                <tr class="align-middle">
                                    <td>
                                        @if ($p->stok <= $p->stok_minimal)
                                            <i class="fas fa-exclamation-triangle text-danger me-1"
                                                title="Stok Hampir Habis"></i>
                                        @endif
                                        {{ $loop->iteration }}.
                                    </td>
                                    <td>
                                        <strong>{{ $p->nama }}</strong>
                                        @if ($p->deskripsi)
                                            <br><small
                                                class="text-muted text-xs">{{ Str::limit($p->deskripsi, 50) }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($p->kategori)
                                            <span class="badge bg-success text-white">{{ $p->kategori->nama }}</span>
                                        @else
                                            <span class="text-muted">Tanpa Kategori</span>
                                        @endif
                                    </td>
                                    <td>Rp{{ number_format($p->hargajual, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="{{ $p->stok <= $p->stok_minimal ? 'text-danger font-bold' : '' }}">
                                            {{ $p->stok }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.produk.show', $p->id) }}"
                                            class="btn btn-info btn-sm text-white" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.produk.edit', $p->id) }}" class="btn btn-warning btn-sm"
                                            title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.produk.destroy', $p->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus produk ini?');"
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


    <!-- Modal Tambah Stok -->
    <div class="modal fade" id="tambahStok" tabindex="-1" data-bs-backdrop="static" aria-labelledby="tambahStokLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahStokLabel">Tambah Stok Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.produk.tambahStok') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="select-produk-stok" class="form-label">Produk</label>
                            <select class="form-control" id="select-produk-stok" name="produk_id" required
                                style="width: 100%;">
                                <option value="" disabled selected>-- Pilih Produk --</option>
                                @foreach ($produk as $p)
                                    <option value="{{ $p->id }}">{{ $p->nama }} (Stok: {{ $p->stok }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="jumlah" class="form-label">Jumlah Penambahan</label>
                            <input type="number" step="0.01" min="0.01" class="form-control" id="jumlah"
                                name="jumlah" placeholder="Contoh: 10 atau 5.5" required>
                            <small class="text-muted text-xs d-block mt-1">Dukungan angka desimal (gunakan titik "." sebagai
                                pemisah desimal, misal: 12.5)</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Import Excel Produk -->
    <div class="modal fade" id="importExcelModal" tabindex="-1" data-bs-backdrop="static"
        aria-labelledby="importExcelModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="importExcelModalLabel">
                        <i class="fas fa-file-excel text-success me-2"></i> Import Produk Excel
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.produk.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <!-- Info / Guide -->
                        <div class="alert alert-light border text-sm mb-3">
                            <strong>Panduan Import Produk:</strong>
                            <ol class="ps-3 mb-0 mt-1">
                                <li>Unduh file template terlebih dahulu.</li>
                                <li>Isi data produk sesuai dengan struktur kolom.</li>
                                <li>Nama produk yang sudah ada di sistem akan diperbarui otomatis.</li>
                                <li>Jika Nama Kategori belum ada, sistem akan membuatkan kategori baru.</li>
                            </ol>
                        </div>

                        <!-- Download Template Button -->
                        <div class="mb-4 text-center">
                            <a href="{{ route('admin.produk.importTemplate') }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-download me-1"></i> Unduh Template Excel Produk
                            </a>
                        </div>

                        <!-- File Input -->
                        <div class="mb-3">
                            <label for="file" class="form-label font-bold">Pilih File Excel (.xlsx, .xls,
                                .csv)</label>
                            <input type="file" class="form-control" id="file" name="file"
                                accept=".xlsx, .xls, .csv" required>
                            <small class="text-muted text-xs d-block mt-1">Ukuran maksimal file: 5 MB.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success text-white">
                            <i class="fas fa-upload me-1"></i> Upload & Import
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script type="text/javascript">
        $(document).ready(function() {
            // Inisialisasi Select2 untuk dropdown produk di dalam modal tambahStok
            $('#select-produk-stok').select2({
                dropdownParent: $('#tambahStok')
            });
        });
    </script>
@endsection
