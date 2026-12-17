<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Layanan;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function admin()
    {
        $totalAnggota = Anggota::count();
        $totalLayanan = Layanan::count();
        $totalPengaduan = Pengaduan::count();

        $pengaduanDiterima = Pengaduan::where('status', 'diterima')->count();
        $pengaduanDiproses = Pengaduan::where('status', 'diproses')->count();
        $pengaduanSelesai = Pengaduan::where('status', 'selesai')->count();

        // Analitis CRM: Layanan paling sering dikeluhkan
        $layananTop = Pengaduan::select('layanan_id', DB::raw('count(*) as total'))
            ->with('layanan')
            ->groupBy('layanan_id')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // Pengaduan terbaru
        $pengaduanTerbaru = Pengaduan::with(['anggota.user', 'layanan'])
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalAnggota',
            'totalLayanan',
            'totalPengaduan',
            'pengaduanDiterima',
            'pengaduanDiproses',
            'pengaduanSelesai',
            'layananTop',
            'pengaduanTerbaru'
        ));
    }

    public function anggota()
    {
        $anggota = Auth::user()->anggota;
        $pengaduanSaya = $anggota
            ? Pengaduan::with('layanan')->where('anggota_id', $anggota->id)->latest()->get()
            : collect();

        $layananAktif = Layanan::where('status_aktif', true)->get();

        return view('anggota.dashboard', compact('anggota', 'pengaduanSaya', 'layananAktif'));
    }
}