<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    // Tambahkan 'role' di dalam protected $fillable:
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    // Tambahkan relasi di bagian bawah class User:
    public function anggota()
    {
        return $this->hasOne(Anggota::class);
    }

    public function interaksi()
    {
        return $this->hasMany(Interaksi::class);
    }
}
