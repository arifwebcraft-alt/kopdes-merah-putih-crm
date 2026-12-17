<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $table = 'layanan';
    protected $fillable = ['nama_layanan', 'kategori', 'deskripsi', 'status_aktif'];

    public function pengaduan()
    {
        return $this->hasMany(Pengaduan::class);
    }
}