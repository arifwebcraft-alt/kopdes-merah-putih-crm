@extends('layouts.app')
@section('title', 'Info Layanan - Kopdes Merah Putih')
@section('page_title', 'Informasi Layanan Koperasi')

@section('content')
<div class="row g-3">
    @forelse ($layanan as $l)
        <div class="col-md-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100" style="border-top: 4px solid #dc2626 !important;">
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h6 class="fw-bold mb-0">{{ $l->nama_layanan }}</h6>
                        <span class="badge bg-danger-subtle text-danger">{{ $l->kategori }}</span>
                    </div>
                    <p class="text-muted small flex-grow-1">
                        {{ $l->deskripsi ?? 'Tidak ada deskripsi layanan.' }}
                    </p>
                    <a href="{{ route('anggota.pengaduan.create') }}" class="btn btn-sm btn-outline-danger mt-2">
                        <i class="bi bi-megaphone me-1"></i> Laporkan Kendala
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-light text-center text-muted border py-4">
                Belum ada layanan koperasi yang aktif saat ini.
            </div>
        </div>
    @endforelse
</div>
@endsection