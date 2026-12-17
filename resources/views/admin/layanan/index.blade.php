@extends('layouts.app')
@section('title', 'Layanan Koperasi - Kopdes CRM')
@section('page_title', 'Kelola Layanan Koperasi')

@section('content')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold text-kopdes">Daftar Produk & Layanan</h6>
        <a href="{{ route('admin.layanan.create') }}" class="btn btn-kopdes btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Layanan
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Nama Layanan</th>
                    <th>Kategori</th>
                    <th>Status</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($layanan as $l)
                    <tr>
                        <td class="ps-3">
                            <div class="fw-semibold">{{ $l->nama_layanan }}</div>
                            <small class="text-muted">{{ $l->deskripsi }}</small>
                        </td>
                        <td><span class="badge bg-danger-subtle text-danger">{{ $l->kategori }}</span></td>
                        <td>
                            @if ($l->status_aktif)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-end pe-3">
                            <a href="{{ route('admin.layanan.edit', $l->id) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.layanan.destroy', $l->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus layanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Belum ada layanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection