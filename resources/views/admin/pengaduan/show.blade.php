@extends('layouts.app')
@section('title', 'Detail Pengaduan - Admin')
@section('page_title', 'Tindak Lanjut Pengaduan')

@section('content')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-5">
        @if ($pengaduan->status === 'selesai')
    <div class="card border-0 shadow-sm mt-3" style="border-left: 4px solid #16a34a !important;">
        <div class="card-header bg-white fw-bold text-success">
            <i class="bi bi-star-fill me-1"></i> Penilaian Kepuasan Anggota
        </div>
        <div class="card-body">
            @if ($pengaduan->survei)
                <div class="mb-1">
                    @for ($i = 1; $i <= 5; $i++)
                        <i class="bi bi-star{{ $i <= $pengaduan->survei->rating ? '-fill text-warning' : ' text-muted' }}"></i>
                    @endfor
                    <strong class="ms-1">({{ $pengaduan->survei->rating }}/5)</strong>
                </div>
                <p class="text-muted small mb-0">
                    Komentar: "{{ $pengaduan->survei->komentar ?? 'Tidak ada komentar.' }}"
                </p>
            @else
                <p class="text-muted small mb-0">Anggota belum mengisi survei kepuasan untuk pengaduan ini.</p>
            @endif
        </div>
    </div>
@endif
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-bold text-kopdes">Detail Tiket Pengaduan</div>
            <div class="card-body">
                <h6 class="fw-bold">{{ $pengaduan->judul }}</h6>
                <p class="small text-muted mb-2">
                    Oleh: <strong>{{ $pengaduan->anggota->user->name ?? '-' }}</strong> |
                    Layanan: <span class="badge bg-danger-subtle text-danger">{{ $pengaduan->layanan->nama_layanan ?? '-' }}</span>
                </p>
                <p class="mb-3">{{ $pengaduan->isi_pengaduan }}</p>
                <div class="small text-muted">
                    Masuk: {{ $pengaduan->created_at->format('d M Y H:i') }}<br>
                    @if ($pengaduan->tanggal_selesai)
                        Selesai: <strong>{{ \Carbon\Carbon::parse($pengaduan->tanggal_selesai)->format('d M Y H:i') }}</strong>
                    @endif
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold text-kopdes">Ubah Status</div>
            <div class="card-body">
                <form action="{{ route('admin.pengaduan.status', $pengaduan->id) }}" method="POST" class="d-flex gap-2">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="form-select">
                        <option value="diterima" {{ $pengaduan->status === 'diterima' ? 'selected' : '' }}>Diterima</option>
                        <option value="diproses" {{ $pengaduan->status === 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="selesai" {{ $pengaduan->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    </select>
                    <button type="submit" class="btn btn-kopdes">Simpan</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold text-kopdes">Riwayat Interaksi (Collaborative CRM)</div>
            <div class="card-body" style="max-height: 360px; overflow-y: auto;">
                @forelse ($pengaduan->interaksi as $chat)
                    <div class="mb-3 p-2 rounded {{ $chat->user->role === 'admin' ? 'bg-danger-subtle ms-5' : 'bg-light me-5' }}">
                        <div class="d-flex justify-content-between small mb-1">
                            <strong>{{ $chat->user->name }} ({{ ucfirst($chat->user->role) }})</strong>
                            <span class="text-muted">{{ $chat->created_at->format('d/m H:i') }}</span>
                        </div>
                        <div class="small">{{ $chat->pesan }}</div>
                    </div>
                @empty
                    <p class="text-muted small text-center py-3">Belum ada tanggapan pada tiket ini.</p>
                @endforelse
            </div>
            <div class="card-footer bg-white">
                <form action="{{ route('admin.pengaduan.interaksi', $pengaduan->id) }}" method="POST" class="d-flex gap-2">
                    @csrf
                    <input type="text" name="pesan" class="form-control" placeholder="Tulis balasan / tindak lanjut..." required>
                    <button type="submit" class="btn btn-kopdes">Kirim</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection