@extends('layouts.app')
@section('title', 'Data Anggota - Kopdes CRM')
@section('page_title', 'Kelola Data Anggota')

@section('content')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <form action="{{ route('admin.anggota.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama / NIK..." value="{{ $search }}">
            <button type="submit" class="btn btn-sm btn-outline-danger">Cari</button>
        </form>
        <a href="{{ route('admin.anggota.create') }}" class="btn btn-kopdes btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Anggota
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">NIK</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Tgl Gabung</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($anggota as $a)
                        <tr>
                            <td class="ps-3">{{ $a->nik }}</td>
                            <td class="fw-semibold">{{ $a->user->name ?? '-' }}</td>
                            <td>{{ $a->user->email ?? '-' }}</td>
                            <td>{{ $a->no_hp }}</td>
                            <td>{{ $a->tanggal_gabung }}</td>
                            <td class="text-end pe-3">
                                <a href="{{ route('admin.anggota.edit', $a->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.anggota.destroy', $a->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus anggota ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data anggota.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if ($anggota->hasPages())
        <div class="card-footer bg-white">
            {{ $anggota->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection