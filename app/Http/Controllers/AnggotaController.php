<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $anggota = Anggota::with('user')
            ->when($search, function ($query, $search) {
                $query->where('nik', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($q) use ($search) {
                          $q->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                      });
            })
            ->latest()
            ->paginate(10);

        return view('admin.anggota.index', compact('anggota', 'search'));
    }

    public function create()
    {
        return view('admin.anggota.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'nik' => 'required|string|max:20|unique:anggota,nik',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
            'tanggal_gabung' => 'required|date',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('password'),
            'role' => 'anggota',
        ]);

        Anggota::create([
            'user_id' => $user->id,
            'nik' => $request->nik,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'tanggal_gabung' => $request->tanggal_gabung,
        ]);

        return redirect()->route('admin.anggota.index')
            ->with('success', 'Anggota berhasil ditambahkan! (Password default: password)');
    }

    public function edit(Anggota $anggota)
    {
        $anggota->load('user');
        return view('admin.anggota.edit', compact('anggota'));
    }

    public function update(Request $request, Anggota $anggota)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $anggota->user_id,
            'nik' => 'required|string|max:20|unique:anggota,nik,' . $anggota->id,
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
            'tanggal_gabung' => 'required|date',
        ]);

        $anggota->user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        $anggota->update([
            'nik' => $request->nik,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'tanggal_gabung' => $request->tanggal_gabung,
        ]);

        return redirect()->route('admin.anggota.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Anggota $anggota)
    {
        $anggota->user()->delete(); // otomatis menghapus anggota karena onDelete cascade
        return redirect()->route('admin.anggota.index')
            ->with('success', 'Data anggota berhasil dihapus.');
    }
}