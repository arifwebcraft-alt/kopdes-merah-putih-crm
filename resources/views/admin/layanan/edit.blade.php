@extends('layouts.app')
@section('title', 'Edit Layanan - Kopdes CRM')
@section('page_title', 'Edit Layanan Koperasi')

@section('content')
<div class="card border-0 shadow-sm" style="max-width: 600px;">
    <div class="card-body">
        <form action="{{ route('admin.layanan.update', $layanan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold small">Nama Layanan</label>
                <input type="text" name="nama_layanan" class="form-control" value="{{ old('nama_layanan', $layanan->nama_layanan) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Kategori</label>
                <select name="kategori" class="form-select" required>
                    @foreach (['Sembako', 'Keuangan', 'Pertanian', 'Lainnya'] as $kat)
                        <option value="{{ $kat }}" {{ $layanan->kategori === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Deskripsi</label>
                <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Status</label>
                <select name="status_aktif" class="form-select">
                    <option value="1" {{ $layanan->status_aktif ? 'selected' : '' }}>Aktif</option>
                    <option value="0" {{ !$layanan->status_aktif ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-kopdes">Perbarui</button>
                <a href="{{ route('admin.layanan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection