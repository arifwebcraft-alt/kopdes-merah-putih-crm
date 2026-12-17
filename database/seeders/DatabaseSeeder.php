<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Anggota;
use App\Models\Layanan;
use App\Models\Pengaduan;
use App\Models\Interaksi;
use App\Models\Survei;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        $admin = User::create([
            'name' => 'Admin Pengurus',
            'email' => 'admin@kopdes.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Buat 5 Akun Anggota
        $daftarNama = [
            ['name' => 'Budi Santoso', 'email' => 'budi@kopdes.test', 'nik' => '1274010101900001'],
            ['name' => 'Siti Aminah', 'email' => 'siti@kopdes.test', 'nik' => '1274010101900002'],
            ['name' => 'Ahmad Fauzi', 'email' => 'ahmad@kopdes.test', 'nik' => '1274010101900003'],
            ['name' => 'Dewi Lestari', 'email' => 'dewi@kopdes.test', 'nik' => '1274010101900004'],
            ['name' => 'Rudi Hartono', 'email' => 'rudi@kopdes.test', 'nik' => '1274010101900005'],
        ];

        $anggotaList = [];
        foreach ($daftarNama as $idx => $item) {
            $user = User::create([
                'name' => $item['name'],
                'email' => $item['email'],
                'password' => Hash::make('password'),
                'role' => 'anggota',
            ]);

            $anggotaList[] = Anggota::create([
                'user_id' => $user->id,
                'nik' => $item['nik'],
                'no_hp' => '08123456789' . $idx,
                'alamat' => 'Jl. Merdeka No. ' . (10 + $idx) . ', Desa Merah Putih',
                'tanggal_gabung' => Carbon::now()->subDays(rand(30, 120))->format('Y-m-d'),
            ]);
        }

        // 3. Layanan Koperasi
        $layananList = [
            Layanan::create([
                'nama_layanan' => 'Gas Elpiji 3 Kg',
                'kategori' => 'Sembako',
                'deskripsi' => 'Penyediaan gas elpiji bersubsidi untuk anggota.',
                'status_aktif' => true,
            ]),
            Layanan::create([
                'nama_layanan' => 'Beras Murah 5 Kg',
                'kategori' => 'Sembako',
                'deskripsi' => 'Beras medium harga terjangkau khusus anggota koperasi.',
                'status_aktif' => true,
            ]),
            Layanan::create([
                'nama_layanan' => 'Simpan Pinjam Usaha',
                'kategori' => 'Keuangan',
                'deskripsi' => 'Pinjaman modal usaha ringan untuk warga desa.',
                'status_aktif' => true,
            ]),
            Layanan::create([
                'nama_layanan' => 'Pupuk & Sarana Pertanian',
                'kategori' => 'Pertanian',
                'deskripsi' => 'Distribusi pupuk bersubsidi dan alat tani untuk petani desa.',
                'status_aktif' => true,
            ]),
        ];

        // 4. Template 20 Pengaduan Otomatis
        $judulList = [
            'Stok Gas Elpiji Kosong',
            'Antrean Beras Terlalu Panjang',
            'Pengajuan Pinjaman Belum Diproses',
            'Jadwal Pengiriman Pupuk Terlambat',
            'Harga Beras Berbeda dengan Info',
            'Pelayanan Kasir Kurang Ramah',
            'Kuota Gas Elpiji Cepat Habis',
            'Informasi Bunga Pinjaman Kurang Jelas',
            'Kemasan Beras 5 Kg Sobek',
            'Waktu Buka Koperasi Terlambat',
            'Pupuk Urea Belum Tersedia',
            'Saldo Simpanan Belum Terupdate',
            'Kesulitan Daftar Anggota Baru',
            'Tutup Lebih Awal dari Jadwal',
            'Saran Tambah Stok Minyak Goreng',
            'Pencairan Dana Usaha Lama',
            'Stok Beras Medium Habis',
            'Konfirmasi Pembayaran Angsuran',
            'Gas Elpiji Segel Rusak',
            'Usulan Layanan Pesan Antar',
        ];

        $statusOptions = ['diterima', 'diproses', 'selesai'];
        $komentarList = [
            'Penanganan sangat cepat dan jelas.',
            'Terima kasih pengurus sudah membantu.',
            'Cukup memuaskan, semoga stok lebih aman.',
            'Respon admin ramah dan solutif.',
        ];

        foreach ($judulList as $i => $judul) {
            $anggota = $anggotaList[$i % count($anggotaList)];
            $layanan = $layananList[$i % count($layananList)];
            $status = $statusOptions[$i % 3];
            $tglMasuk = Carbon::now()->subDays(rand(2, 25));

            $pengaduan = Pengaduan::create([
                'anggota_id' => $anggota->id,
                'layanan_id' => $layanan->id,
                'judul' => $judul,
                'isi_pengaduan' => 'Mohon tindak lanjut terkait kendala "' . $judul . '" pada layanan ' . $layanan->nama_layanan . ' agar pelayanan ke depan semakin baik.',
                'status' => $status,
                'tanggal_selesai' => $status === 'selesai' ? $tglMasuk->copy()->addDays(rand(1, 3)) : null,
                'created_at' => $tglMasuk,
                'updated_at' => $tglMasuk,
            ]);

            // Tambahkan log interaksi balasan admin untuk status diproses/selesai
            if ($status !== 'diterima') {
                Interaksi::create([
                    'pengaduan_id' => $pengaduan->id,
                    'user_id' => $admin->id,
                    'pesan' => 'Terima kasih laporannya. Saat ini tim pengurus sedang menindaklanjuti kendala tersebut.',
                ]);
            }

            // Tambahkan survei kepuasan otomatis untuk status selesai
            if ($status === 'selesai') {
                Survei::create([
                    'pengaduan_id' => $pengaduan->id,
                    'rating' => rand(3, 5),
                    'komentar' => $komentarList[array_rand($komentarList)],
                ]);
            }
        }
    }
}