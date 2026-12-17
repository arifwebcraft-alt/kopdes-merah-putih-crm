<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $table = 'pengaduan';
    protected $fillable = [
        'anggota_id', 'layanan_id', 'judul',
        'isi_pengaduan', 'status', 'tanggal_selesai'
    ];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }

    public function interaksi()
    {
        return $this->hasMany(Interaksi::class);
    }

    public function survei()
    {
        return $this->hasOne(Survei::class);
    }
}