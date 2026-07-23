@extends('admin.template')

@section('content')
    <div class="row">
        <div class="col-12">
            <a href="#tambahKategori" type="button" data-bs-toggle="modal" class="btn btn-primary btn-sm float-end">+
                Kategori</a>
            <div class="white-box">
                <div class="box-title mb-3">Daftar Kategori Produk</div>

                <div class="table-responsive">
                    <table id="dataTables" class="table">
                        <thead>
                            <tr>
                                <th style="width: 10%">No</th>
                                <th style="width: 25%">Foto</th>
                                <th>Nama Kategori</th>
                                <th style="width: 20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kategori as $k)
                                <tr>
                                    <td>{{ $loop->iteration }}.</td>
                                    <td>
                                        @if ($k->foto)
                                            <img src="{{ asset('uploads/kategori/' . $k->foto) }}" alt="{{ $k->nama }}"
                                                class="img-thumbnail"
                                                style="max-height: 60px; max-width: 100px; object-fit: cover;">
                                        @else
                                            <span class="text-muted">Tidak ada foto</span>
                                        @endif
                                    </td>
                                    <td>{{ $k->nama }}</td>
                                    <td>
                                        <a href="#editKategori" type="button" data-bs-toggle="modal"
                                            class="btn btn-warning btn-sm" data-id="{{ $k->id }}"
                                            data-nama="{{ $k->nama }}"
                                            data-foto="{{ asset('uploads/kategori/' . $k->foto) }}">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.kategori.destroy', $k->id) }}" method="POST"
                                            style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus kategori ini?');">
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

    <!-- Modal Tambah Kategori -->
    <div class="modal fade" id="tambahKategori" tabindex="-1" data-bs-backdrop="static"
        aria-labelledby="tambahKategoriLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="tambahKategoriLabel">Tambah Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.kategori.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Kategori</label>
                            <input type="text" class="form-control" id="nama" name="nama" required>
                        </div>
                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto Kategori (Opsional)</label>
                            <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                            <small class="text-muted text-xs d-block mt-1">Format: jpeg, png, jpg, gif, webp. Maks:
                                2MB.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Tambah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Kategori -->
    <div class="modal fade" id="editKategori" tabindex="-1" data-bs-backdrop="static" aria-labelledby="editKategoriLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editKategoriLabel">Edit Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="formEditKategori" method="POST" action="" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <input type="hidden" name="id" id="edit_id">

                        <div class="text-center mb-3">
                            <label class="form-label d-block text-start">Foto Saat Ini</label>
                            <img id="edit-preview-foto" src="" alt="Preview Foto"
                                class="img-fluid img-thumbnail" style="max-height: 120px; object-fit: cover;">
                        </div>

                        <div class="mb-3">
                            <label for="edit_nama" class="form-label">Nama Kategori</label>
                            <input type="text" class="form-control" id="edit_nama" name="nama" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit_foto" class="form-label">Foto Baru (Opsional)</label>
                            <input type="file" class="form-control" id="edit_foto" name="foto" accept="image/*">
                            <small class="text-muted text-xs d-block mt-1">Biarkan kosong jika tidak ingin mengubah foto.
                                Format: jpeg, png, jpg, gif, webp. Maks: 2MB.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const editButtons = document.querySelectorAll('a[data-bs-toggle="modal"][href="#editKategori"]');

            editButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const id = this.dataset.id;
                    const nama = this.dataset.nama;
                    const foto = this.dataset.foto;

                    const form = document.getElementById('formEditKategori');
                    form.action = "{{ url('admin/kategori') }}/" + id;

                    document.getElementById('edit_id').value = id;
                    document.getElementById('edit_nama').value = nama;

                    const preview = document.getElementById('edit-preview-foto');
                    if (foto && !foto.endsWith('undefined') && !foto.endsWith('null') && foto !==
                        '') {
                        preview.src = foto;
                        preview.style.display = 'inline-block';
                    } else {
                        preview.src = '';
                        preview.style.display = 'none';
                    }
                });
            });
        });
    </script>
@endsection
