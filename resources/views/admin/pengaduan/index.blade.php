@extends('layouts.app')
@section('title', 'Pengaduan & CRM - Kopdes')
@section('page_title', 'Daftar Pengaduan Anggota')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <form action="{{ route('admin.pengaduan.index') }}" method="GET" class="d-flex gap-2">
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="diterima" {{ $status === 'diterima' ? 'selected' : '' }}>Diterima</option>
                <option value="diproses" {{ $status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                <option value="selesai" {{ $status === 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-3">Judul</th>
                    <th>Anggota</th>
                    <th>Layanan</th>
                    <th>Status</th>
                    <th>Tgl Masuk</th>
                    <th class="text-end pe-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengaduan as $p)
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
                        <td class="small text-muted">{{ $p->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-end pe-3">
                            <a href="{{ route('admin.pengaduan.show', $p->id) }}" class="btn btn-sm btn-kopdes">Tindak Lanjut</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada pengaduan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection