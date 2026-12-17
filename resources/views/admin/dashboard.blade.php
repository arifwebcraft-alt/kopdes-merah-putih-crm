@extends('layouts.app')

@section('title', 'Dashboard Admin - Kopdes Merah Putih')
@section('page_title', 'Dashboard Analitis CRM')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card card-stat shadow-sm p-3 bg-white">
            <small class="text-muted fw-semibold">Total Anggota</small>
            <h3 class="fw-bold mb-0 text-dark mt-1">{{ $totalAnggota }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat shadow-sm p-3 bg-white" style="border-left-color: #f59e0b;">
            <small class="text-muted fw-semibold">Pengaduan Diterima</small>
            <h3 class="fw-bold mb-0 text-warning mt-1">{{ $pengaduanDiterima }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat shadow-sm p-3 bg-white" style="border-left-color: #0ea5e9;">
            <small class="text-muted fw-semibold">Sedang Diproses</small>
            <h3 class="fw-bold mb-0 text-info mt-1">{{ $pengaduanDiproses }}</h3>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat shadow-sm p-3 bg-white" style="border-left-color: #16a34a;">
            <small class="text-muted fw-semibold">Pengaduan Selesai</small>
            <h3 class="fw-bold mb-0 text-success mt-1">{{ $pengaduanSelesai }}</h3>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Pengaduan Terbaru -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-kopdes"><i class="bi bi-clock-history me-1"></i> Pengaduan Terbaru</h6>
                <span class="badge bg-light text-dark border">Total: {{ $totalPengaduan }}</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Judul</th>
                                <th>Anggota</th>
                                <th>Layanan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pengaduanTerbaru as $p)
                                <tr>
                                    <td class="ps-3 fw-semibold">{{ $p->judul }}</td>
                                    <td>{{ $p->anggota->user->name ?? '-' }}</td>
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
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Belum ada data pengaduan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Analitis Layanan Paling Dikeluhkan -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-kopdes"><i class="bi bi-bar-chart me-1"></i> Layanan Paling Dikeluhkan</h6>
            </div>
            <div class="card-body">
                @forelse ($layananTop as $item)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small fw-semibold">{{ $item->layanan->nama_layanan ?? 'Layanan' }}</span>
                        <span class="badge bg-danger rounded-pill">{{ $item->total }} keluhan</span>
                    </div>
                    <div class="progress mb-3" style="height: 6px;">
                        <div class="progress-bar bg-danger" style="width: {{ $totalPengaduan > 0 ? ($item->total / $totalPengaduan) * 100 : 0 }}%"></div>
                    </div>
                @empty
                    <p class="text-muted small mb-0 text-center py-3">Belum ada data analitis.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection