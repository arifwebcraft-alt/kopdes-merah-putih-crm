@extends('layouts.app')
@section('title', 'Edit Anggota - Kopdes CRM')
@section('page_title', 'Edit Data Anggota')

@section('content')
<div class="card border-0 shadow-sm" style="max-width: 650px;">
    <div class="card-body">
        <form action="{{ route('admin.anggota.update', $anggota->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label fw-semibold small">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $anggota->user->name) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $anggota->user->email) }}" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold small">NIK</label>
                    <input type="text" name="nik" class="form-control" value="{{ old('nik', $anggota->nik) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold small">No. HP</label>
                    <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $anggota->no_hp) }}" required>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Alamat</label>
                <textarea name="alamat" rows="2" class="form-control" required>{{ old('alamat', $anggota->alamat) }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Tanggal Gabung</label>
                <input type="date" name="tanggal_gabung" class="form-control" value="{{ old('tanggal_gabung', $anggota->tanggal_gabung) }}" required>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-kopdes">Perbarui</button>
                <a href="{{ route('admin.anggota.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection