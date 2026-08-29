@extends('admin.template')
@section('content')
    <div class="white-box">
        <div class="box-title mb-3">Pengaturan Website</div>

        <form action="{{ route('admin.website.update') }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Website</label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama', $website->nama ?? '') }}"
                        required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Meta Keyword</label>
                    <input type="text" name="keyword" class="form-control"
                        value="{{ old('keyword', $website->keyword ?? '') }}" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="4" required>{{ old('deskripsi', $website->deskripsi ?? '') }}</textarea>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="4" required>{{ old('alamat', $website->alamat ?? '') }}</textarea>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">URL API Machine Learning (Python)</label>
                    <input type="url" name="api" class="form-control"
                        value="{{ old('api', $website->api ?? '') }}"
                        placeholder="Contoh: http://127.0.0.1:5000">
                    <small class="text-muted">Endpoint service API Python untuk training & prediksi penjualan.</small>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Jadwal Training Model Otomatis (WIB)</label>
                    <input type="time" name="jadwal_training" class="form-control"
                        value="{{ old('jadwal_training', $website->jadwal_training ?? '00:00') }}"
                        required>
                    <small class="text-muted">Format jam:menit (24 jam). Default: 00:00 (Tengah Malam).</small>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Icon Website</label><br>
                    <input type="file" name="icon" class="form-control mb-2">
                    <small class="text-muted d-block mb-3">Format file yang diperbolehkan: jpeg, png, jpg, ico, webp (Maks.
                        1MB)</small>
                    @if (!empty($website->icon))
                        <img src="{{ asset('img/' . $website->icon) }}" alt="Icon" width="50"
                            class="border p-1 bg-light rounded">
                    @endif
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Logo Website</label><br>
                    <input type="file" name="logo" class="form-control mb-2">
                    <small class="text-muted d-block mb-3">Format file yang diperbolehkan: jpeg, png, jpg, webp (Maks.
                        2MB)</small>
                    @if (!empty($website->logo))
                        <img src="{{ asset('img/' . $website->logo) }}" alt="Logo" width="100"
                            class="border p-1 bg-light rounded">
                    @endif
                </div>
            </div>

            <div class="mt-3 overflow-hidden">
                <button type="submit" class="btn btn-primary float-end">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
