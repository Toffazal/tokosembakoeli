@extends('admin.template')

@section('content')
    <div class="row">
        <div class="col-12">
            <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary btn-sm text-white mb-3">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
        <div class="col-12">
            <div class="white-box">
                <h3 class="box-title mb-4">Edit Produk</h3>

                <form action="{{ route('admin.produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    @if ($produk->foto)
                        <div class="mb-4">
                            <label class="form-label d-block text-start">Foto Saat Ini</label>
                            <img src="{{ asset('uploads/produk/' . $produk->foto) }}" alt="{{ $produk->nama }}"
                                class="img-fluid img-thumbnail" style="max-height: 150px; object-fit: cover;">
                        </div>
                    @endif

                    <div class="row">
                        <!-- Kolom Kiri -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Produk</label>
                                <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                    id="nama" name="nama" value="{{ old('nama', $produk->nama) }}" required>
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="kategori_id" class="form-label">Kategori</label>
                                <select class="form-select @error('kategori_id') is-invalid @enderror" id="kategori_id"
                                    name="kategori_id">
                                    <option value="">-- Tanpa Kategori --</option>
                                    @foreach ($kategori as $cat)
                                        <option value="{{ $cat->id }}"
                                            {{ old('kategori_id', $produk->kategori_id) == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->nama }}</option>
                                    @endforeach
                                </select>
                                @error('kategori_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="hargamodal" class="form-label">Harga Modal</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control @error('hargamodal') is-invalid @enderror"
                                        id="hargamodal" name="hargamodal" min="0" step="any"
                                        value="{{ old('hargamodal', (float) $produk->hargamodal) }}" required>
                                </div>
                                @error('hargamodal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="hargajual" class="form-label">Harga Jual</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control @error('hargajual') is-invalid @enderror"
                                        id="hargajual" name="hargajual" min="0" step="any"
                                        value="{{ old('hargajual', (float) $produk->hargajual) }}" required>
                                </div>
                                @error('hargajual')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Kolom Kanan -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="stok" class="form-label">Stok</label>
                                <input type="number" class="form-control @error('stok') is-invalid @enderror"
                                    id="stok" name="stok" min="0" value="{{ old('stok', $produk->stok) }}"
                                    required>
                                @error('stok')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="stok_minimal" class="form-label">Stok Minimal</label>
                                <input type="number" class="form-control @error('stok_minimal') is-invalid @enderror"
                                    id="stok_minimal" name="stok_minimal" min="0"
                                    value="{{ old('stok_minimal', $produk->stok_minimal) }}" required>
                                @error('stok_minimal')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                                @error('deskripsi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="foto" class="form-label">Foto Baru (Opsional)</label>
                                <input type="file" class="form-control @error('foto') is-invalid @enderror"
                                    id="foto" name="foto" accept="image/*">
                                <small class="text-muted text-xs d-block mt-1">Biarkan kosong jika tidak ingin mengubah
                                    foto. Format: jpeg, png, jpg, gif, webp. Maks: 2MB.</small>
                                @error('foto')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 text-end">
                        <a href="{{ route('admin.produk.index') }}" class="btn btn-light me-2">Batal</a>
                        <button type="submit" class="btn btn-primary text-white">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
