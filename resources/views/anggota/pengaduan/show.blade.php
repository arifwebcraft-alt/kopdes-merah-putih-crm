@extends('layouts.app')
@section('title', 'Detail Pengaduan - Anggota')
@section('page_title', 'Detail & Tanggapan Pengaduan')

@section('content')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- 1. Card Detail Pengaduan -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <h5 class="fw-bold mb-1">{{ $pengaduan->judul }}</h5>
                <small class="text-muted">Layanan: {{ $pengaduan->layanan->nama_layanan ?? '-' }} | {{ $pengaduan->created_at->format('d M Y H:i') }}</small>
            </div>
            @if ($pengaduan->status === 'diterima')
                <span class="badge bg-warning text-dark">Diterima</span>
            @elseif ($pengaduan->status === 'diproses')
                <span class="badge bg-info text-dark">Diproses</span>
            @else
                <span class="badge bg-success">Selesai</span>
            @endif
        </div>
        <hr>
        <p class="mb-0">{{ $pengaduan->isi_pengaduan }}</p>
    </div>
</div>

<!-- 2. Card Survei Kepuasan (muncul di luar chat saat status selesai) -->
@if ($pengaduan->status === 'selesai')
    <div class="card border-0 shadow-sm mb-4" style="border-left: 4px solid #16a34a !important;">
        <div class="card-header bg-white fw-bold text-success">
            <i class="bi bi-star-fill me-1"></i> Survei Kepuasan Pelayanan
        </div>
        <div class="card-body">
            @if ($pengaduan->survei)
                <div class="mb-1">
                    <strong>Rating Anda:</strong>
                    @for ($i = 1; $i <= 5; $i++)
                        <i class="bi bi-star{{ $i <= $pengaduan->survei->rating ? '-fill text-warning' : ' text-muted' }}"></i>
                    @endfor
                    <span class="ms-1 small text-muted">({{ $pengaduan->survei->rating }}/5)</span>
                </div>
                <p class="text-muted small mb-0">Komentar: "{{ $pengaduan->survei->komentar ?? '-' }}"</p>
            @else
                <form action="{{ route('anggota.pengaduan.survei', $pengaduan->id) }}" method="POST">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small fw-semibold">Berikan Penilaian (1 - 5 Bintang)</label>
                        <select name="rating" class="form-select form-select-sm" style="max-width: 220px;" required>
                            <option value="5">⭐⭐⭐⭐⭐ (5) - Sangat Puas</option>
                            <option value="4">⭐⭐⭐⭐ (4) - Puas</option>
                            <option value="3">⭐⭐⭐ (3) - Cukup</option>
                            <option value="2">⭐⭐ (2) - Kurang Puas</option>
                            <option value="1">⭐ (1) - Tidak Puas</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Komentar / Saran (Opsional)</label>
                        <textarea name="komentar" rows="2" class="form-control form-control-sm" placeholder="Bagaimana penanganan pengaduan Anda?"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success btn-sm">Kirim Penilaian</button>
                </form>
            @endif
        </div>
    </div>
@endif

<!-- 3. Card Percakapan dengan Pengurus -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold text-kopdes">Percakapan dengan Pengurus</div>
    <div class="card-body" style="max-height: 350px; overflow-y: auto;">
        @forelse ($pengaduan->interaksi as $chat)
            <div class="mb-3 p-2 rounded {{ $chat->user_id === Auth::id() ? 'bg-danger-subtle ms-5' : 'bg-light me-5' }}">
                <div class="d-flex justify-content-between small mb-1">
                    <strong>{{ $chat->user->name }} ({{ ucfirst($chat->user->role) }})</strong>
                    <span class="text-muted">{{ $chat->created_at->format('d/m H:i') }}</span>
                </div>
                <div class="small">{{ $chat->pesan }}</div>
            </div>
        @empty
            <p class="text-muted small text-center py-3">Belum ada balasan dari pengurus.</p>
        @endforelse
    </div>
    <div class="card-footer bg-white">
        <form action="{{ route('anggota.pengaduan.interaksi', $pengaduan->id) }}" method="POST" class="d-flex gap-2">
            @csrf
            <input type="text" name="pesan" class="form-control" placeholder="Tulis balasan tambahan..." required>
            <button type="submit" class="btn btn-kopdes">Kirim</button>
        </form>
    </div>
</div>
@endsection