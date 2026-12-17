@extends('layouts.app')
@section('title', 'Pengaduan Saya - Kopdes')
@section('page_title', 'Pengaduan Saya')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold text-kopdes">Riwayat Tiket Pengaduan</h6>
        <a href="{{ route('anggota.pengaduan.create') }}" class="btn btn-kopdes btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Buat Pengaduan
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Judul</th>
                    <th>Layanan</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengaduan as $p)
                    <tr>
                        <td class="ps-3 fw-semibold">{{ $p->judul }}</td>
                        <td>{{ $p->layanan->nama_layanan ?? '-' }}</td>
                        <td>
                            @if ($p->status === 'diterima')
                                <span class="badge bg-warning text-dark">Diterima</span>
                            @elseif ($p->status === 'diproses')
                                <span class="badge bg-info text-dark">Diproses</span>
                            @else
                                <span class="badge bg-success">Selesai</span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $p->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-end pe-3">
                            <a href="{{ route('anggota.pengaduan.show', $p->id) }}" class="btn btn-sm btn-outline-danger">Lihat & Balas</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada pengaduan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection