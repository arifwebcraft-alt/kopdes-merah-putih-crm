<?php

namespace App\Http\Controllers;

use App\Models\Survei;
use App\Models\Interaksi;
use App\Models\Layanan;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengaduanController extends Controller
{
    // Daftar pengaduan untuk ADMIN
    public function adminIndex(Request $request)
    {
        $status = $request->status;
        $pengaduan = Pengaduan::with(['anggota.user', 'layanan'])
            ->when($status, function ($q, $status) {
                $q->where('status', $status);
            })
            ->latest()
            ->paginate(10);

        return view('admin.pengaduan.index', compact('pengaduan', 'status'));
    }

    // Detail & Tindak Lanjut untuk ADMIN
    public function adminShow(Pengaduan $pengaduan)
    {
        $pengaduan->load(['anggota.user', 'layanan', 'interaksi.user', 'survei']);
        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    // Ubah status pengaduan oleh ADMIN
    public function updateStatus(Request $request, Pengaduan $pengaduan)
    {
        $request->validate([
            'status' => 'required|in:diterima,diproses,selesai',
        ]);

        $data = ['status' => $request->status];
        if ($request->status === 'selesai') {
            $data['tanggal_selesai'] = now();
        } else {
            $data['tanggal_selesai'] = null;
        }

        $pengaduan->update($data);

        return back()->with('success', 'Status pengaduan berhasil diperbarui.');
    }

    // Daftar pengaduan milik ANGGOTA yang login
    public function anggotaIndex()
    {
        $anggota = Auth::user()->anggota;
        $pengaduan = $anggota
            ? Pengaduan::with('layanan')->where('anggota_id', $anggota->id)->latest()->get()
            : collect();

        return view('anggota.pengaduan.index', compact('pengaduan'));
    }

    // Form buat pengaduan baru oleh ANGGOTA
    public function anggotaCreate()
    {
        $layanan = Layanan::where('status_aktif', true)->get();
        return view('anggota.pengaduan.create', compact('layanan'));
    }

    // Simpan pengaduan baru oleh ANGGOTA
    public function anggotaStore(Request $request)
    {
        $request->validate([
            'layanan_id' => 'required|exists:layanan,id',
            'judul' => 'required|string|max:255',
            'isi_pengaduan' => 'required|string',
        ]);

        $anggota = Auth::user()->anggota;
        if (! $anggota) {
            return back()->withErrors(['error' => 'Profil anggota tidak ditemukan.']);
        }

        $pengaduan = Pengaduan::create([
            'anggota_id' => $anggota->id,
            'layanan_id' => $request->layanan_id,
            'judul' => $request->judul,
            'isi_pengaduan' => $request->isi_pengaduan,
            'status' => 'diterima',
        ]);

        return redirect()->route('anggota.pengaduan.show', $pengaduan->id)
            ->with('success', 'Pengaduan berhasil dikirim! Pengurus akan segera menindaklanjuti.');
    }

    // Detail & Balasan untuk ANGGOTA
    public function anggotaShow(Pengaduan $pengaduan)
    {
        $anggota = Auth::user()->anggota;
        if (! $anggota || $pengaduan->anggota_id !== $anggota->id) {
            abort(403, 'Anda tidak berhak mengakses pengaduan ini.');
        }

        $pengaduan->load(['layanan', 'interaksi.user']);
        return view('anggota.pengaduan.show', compact('pengaduan'));
    }

    // Kirim balasan / log interaksi (Admin & Anggota)
    public function storeInteraksi(Request $request, Pengaduan $pengaduan)
    {
        $request->validate([
            'pesan' => 'required|string',
        ]);

        Interaksi::create([
            'pengaduan_id' => $pengaduan->id,
            'user_id' => Auth::id(),
            'pesan' => $request->pesan,
        ]);

        return back()->with('success', 'Tanggapan berhasil dikirim.');
    }

    // Simpan survei kepuasan oleh ANGGOTA (hanya jika status selesai)
    public function storeSurvei(Request $request, Pengaduan $pengaduan)
    {
        $anggota = Auth::user()->anggota;
        if (! $anggota || $pengaduan->anggota_id !== $anggota->id) {
            abort(403, 'Akses ditolak.');
        }

        if ($pengaduan->status !== 'selesai') {
            return back()->withErrors(['error' => 'Survei hanya bisa diisi setelah pengaduan selesai.']);
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:500',
        ]);

        Survei::updateOrCreate(
            ['pengaduan_id' => $pengaduan->id],
            [
                'rating' => $request->rating,
                'komentar' => $request->komentar,
            ]
        );

        return back()->with('success', 'Terima kasih! Penilaian kepuasan Anda berhasil disimpan.');
    }
}