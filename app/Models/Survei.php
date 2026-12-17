<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Survei extends Model
{
    protected $table = 'survei';
    protected $fillable = ['pengaduan_id', 'rating', 'komentar'];

    public function pengaduan()
    {
        return $this->belongsTo(Pengaduan::class);
    }
}