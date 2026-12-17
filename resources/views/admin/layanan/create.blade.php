@extends('layouts.app')
@section('title', 'Tambah Layanan - Kopdes CRM')
@section('page_title', 'Tambah Layanan Koperasi')

@section('content')
<div class="card border-0 shadow-sm" style="max-width: 600px;">
    <div class="card-body">
        <form action="{{ route('admin.layanan.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold small">Nama Layanan</label>
                <input type="text" name="nama_layanan" class="form-control" value="{{ old('nama_layanan') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Kategori</label>
                <select name="kategori" class="form-select" required>
                    <option value="Sembako">Sembako</option>
                    <option value="Keuangan">Keuangan</option>
                    <option value="Pertanian">Pertanian</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi') }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Status</label>
                <select name="status_aktif" class="form-select">
                    <option value="1">Aktif</option>
                    <option value="0">Nonaktif</option>
                </select>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-kopdes">Simpan</button>
                <a href="{{ route('admin.layanan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection