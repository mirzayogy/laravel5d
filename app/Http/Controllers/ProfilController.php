<?php

namespace App\Http\Controllers;

use App\Services\BerkasService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profil.edit', ['user' => $request->user()]);
    }

    public function update(Request $request, BerkasService $berkas): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'foto_profil' => ['nullable', ...BerkasService::ATURAN_FOTO],
            'password_lama' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], $this->pesan, ['name' => 'nama', 'password' => 'password baru']);

        $user = $request->user();
        $fotoLama = $user->foto_profil;
        $user->fill(['name' => $data['name'], 'no_hp' => $data['no_hp'] ?? null]);

        if (filled($data['password'] ?? null)) {
            $user->password = $data['password'];
        }

        if ($request->hasFile('foto_profil')) {
            $user->foto_profil = $berkas->simpan($request->file('foto_profil'), 'profil');
        }

        $user->save();

        if ($user->foto_profil !== $fotoLama) {
            $berkas->hapus($fotoLama);
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
