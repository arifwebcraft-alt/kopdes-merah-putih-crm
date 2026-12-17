@extends('layouts.app')
@section('title', 'Buat Pengaduan - Kopdes')
@section('page_title', 'Kirim Pengaduan Baru')

@section('content')
<div class="card border-0 shadow-sm" style="max-width: 650px;">
    <div class="card-body">
        <form action="{{ route('anggota.pengaduan.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold small">Pilih Layanan Terkait</label>
                <select name="layanan_id" class="form-select" required>
                    <option value="">-- Pilih Layanan --</option>
                    @foreach ($layanan as $l)
                        <option value="{{ $l->id }}">{{ $l->nama_layanan }} ({{ $l->kategori }})</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Judul Pengaduan</label>
                <input type="text" name="judul" class="form-control" placeholder="Contoh: Stok gas elpiji habis" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Isi Pengaduan</label>
                <textarea name="isi_pengaduan" rows="4" class="form-control" placeholder="Jelaskan keluhan atau saran Anda..." required></textarea>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-kopdes">Kirim Pengaduan</button>
                <a href="{{ route('anggota.pengaduan.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection