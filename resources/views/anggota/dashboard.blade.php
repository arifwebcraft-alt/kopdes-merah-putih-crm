@extends('layouts.app')

@section('title', 'Beranda Anggota - Kopdes Merah Putih')
@section('page_title', 'Beranda Anggota')

@section('content')
<div class="card border-0 shadow-sm mb-4 bg-white" style="border-left: 5px solid #dc2626 !important;">
    <div class="card-body d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-1">Selamat Datang, {{ Auth::user()->name }}!</h5>
            <p class="text-muted small mb-0">
                NIK: <strong>{{ $anggota->nik ?? '-' }}</strong> | Bergabung sejak: <strong>{{ $anggota->tanggal_gabung ?? '-' }}</strong>
            </p>
        </div>
        <a href="{{ route('anggota.pengaduan.create') }}" class="btn btn-kopdes btn-sm px-3">
            <i class="bi bi-plus-circle me-1"></i> Kirim Pengaduan
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-kopdes">Riwayat Pengaduan Saya</h6>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Judul</th>
                            <th>Layanan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengaduanSaya as $p)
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
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">Anda belum pernah mengirim pengaduan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-kopdes">Layanan Koperasi Aktif</h6>
            </div>
            <div class="card-body">
                @foreach ($layananAktif as $l)
                    <div class="border-bottom pb-2 mb-2">
                        <div class="fw-semibold">{{ $l->nama_layanan }}</div>
                        <small class="badge bg-danger-subtle text-danger mb-1">{{ $l->kategori }}</small>
                        <p class="text-muted small mb-0">{{ $l->deskripsi }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection