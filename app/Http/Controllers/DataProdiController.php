<?php

namespace App\Http\Controllers;

use App\Models\{Booking, Dosen, Mahasiswa, Prodi};
use Illuminate\Http\Request;

class DataProdiController extends Controller
{
    public function index()
    {
        return view('data-prodi', [
            'prodi' => Prodi::orderBy('nama_prodi')->get(),
            'dosen' => Dosen::with('user')->withCount('mahasiswa')->get()->groupBy('prodi_id'),
            'mahasiswa' => Mahasiswa::with('user')->orderBy('nim')->get()->groupBy('prodi_id'),
        ]);
    }

    public function pilih(Request $request, Mahasiswa $mahasiswa)
    {
        $data = $request->validate(['dosen_id' => ['nullable', 'exists:dosen,id']]);
        $id = $data['dosen_id'] ?? null;
        if ($id && Mahasiswa::where('dosen_id', $id)->whereKeyNot($mahasiswa->id)->count() >= 5) {
            return back()->with('success', 'Dosen itu sudah membimbing 5 mahasiswa.');
        }
        abort_if($id && Dosen::find($id)->prodi_id !== $mahasiswa->prodi_id, 422);
        $mahasiswa->update(['dosen_id' => $id]);

        return back()->with('success', "Pembimbing {$mahasiswa->user->name} disimpan.");
    }

    public function belumAktif()
    {
        $pernah = Booking::where('status', 'selesai')->pluck('mahasiswa_id')->flip();
        $semua = Mahasiswa::with('user')->orderBy('nim')->get()
            ->filter(fn ($m) => ! $m->user->last_login_at || ! $pernah->has($m->id));

        return view('belum-aktif', compact('semua', 'pernah'));
    }
}
