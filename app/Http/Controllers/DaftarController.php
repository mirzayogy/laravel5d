<?php

namespace App\Http\Controllers;

use App\Models\{Mahasiswa, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, DB};

class DaftarController extends Controller
{
    public function form()
    {
        return view('auth.daftar');
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'nim' => ['required', 'max:20', 'unique:mahasiswa,nim'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'prodi_id' => ['required', 'exists:prodi,id'],
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create(['name' => $data['name'], 'email' => $data['email'], 'password' => \Illuminate\Support\Str::random(20), 'role' => 'mahasiswa']);
            Mahasiswa::create(['user_id' => $user->id, 'nim' => $data['nim'], 'jenis_kelamin' => $data['jenis_kelamin'], 'prodi_id' => $data['prodi_id']]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('profil')->with('success', 'Akun dibuat. Catat kode pembayaranmu, itu password untuk login.');
    }
}
