<?php

namespace App\Http\Controllers;

use App\Models\{Dosen, Mahasiswa, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    private function info(User $user): array
    {
        return match ($user->role) {
            'mahasiswa' => [Mahasiswa::where('user_id', $user->id)->first(), ['judul_skripsi' => 'Judul skripsi', 'tahap' => 'Tahap saat ini', 'deskripsi' => 'Gambaran penelitian', 'no_hp' => 'No. HP']],
            'dosen' => [Dosen::where('user_id', $user->id)->first(), ['ruangan' => 'Ruangan', 'no_hp' => 'No. HP']],
            default => [null, []],
        };
    }

    private function cekAkses(User $target): void
    {
        $saya = auth()->user();
        $boleh = $saya->id === $target->id;
        if (! $boleh && $saya->role === 'dosen') {
            $boleh = Mahasiswa::where('user_id', $target->id)->whereHas('dosen', fn ($q) => $q->where('user_id', $saya->id))->exists();
        }
        if (! $boleh && $saya->role === 'mahasiswa') {
            $boleh = Mahasiswa::where('user_id', $saya->id)->whereHas('dosen', fn ($q) => $q->where('user_id', $target->id))->exists();
        }
        abort_unless($boleh, 403);
    }

    public function form(Request $request)
    {
        [$data, $kolom] = $this->info($request->user());

        return view('profil', compact('data', 'kolom'));
    }

    public function lihat(User $user)
    {
        $this->cekAkses($user);
        [$data, $kolom] = $this->info($user);

        return view('profil-lihat', compact('user', 'data', 'kolom'));
    }

    public function simpan(Request $request)
    {
        $valid = $request->validate([
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'password_lama' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'min:6', 'confirmed'],
            'judul_skripsi' => ['nullable', 'max:255'],
            'tahap' => ['nullable', 'max:100'],
            'deskripsi' => ['nullable', 'max:2000'],
            'ruangan' => ['nullable', 'max:100'],
            'no_hp' => ['nullable', 'max:20'],
        ]);
        $user = $request->user();
        if ($request->hasFile('foto')) {
            if ($user->foto) {
                Storage::disk('local')->delete($user->foto);
            }
            $user->foto = $request->file('foto')->store('foto', 'local');
        }
        if (! empty($valid['password'])) {
            $user->password = $valid['password'];
        }
        $user->save();

        [$data, $kolom] = $this->info($user);
        $data?->update($request->only(array_keys($kolom)));

        return back()->with('success', 'Profil tersimpan.');
    }

    public function password(Request $request)
    {
        $data = $request->validate([
            'password_lama' => ['required', 'current_password'],
            'password' => ['required', 'min:6', 'confirmed', 'different:password_lama'],
        ]);
        $request->user()->forceFill(['password' => $data['password']])->save();

        return back()->with('success', 'Password diganti.');
    }

    public function foto(?User $user = null)
    {
        $user ??= auth()->user();
        $this->cekAkses($user);
        abort_unless($user->foto, 404);

        return response()->file(Storage::disk('local')->path($user->foto));
    }
}
