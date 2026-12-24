<?php

namespace App\Http\Controllers;

use App\Models\PengaturanOutlet;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;

class PengaturanOutletController extends Controller
{
    public function edit()
    {
        $outlet = PengaturanOutlet::aktif();

        return view('pengaturan.edit', compact('outlet'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nama_outlet' => ['required', 'string', 'max:100'],
            'tagline' => ['nullable', 'string', 'max:150'],
            'kota' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string'],
            'telepon' => ['required', 'string', 'max:30'],
            'jam_operasional' => ['required', 'string', 'max:100'],
            'biaya_antar_default' => ['required', 'numeric', 'min:0'],
            'catatan_nota' => ['required', 'string', 'max:255'],
        ], [
            'nama_outlet.required' => 'Nama outlet wajib diisi.',
            'kota.required' => 'Kota wajib diisi.',
            'alamat.required' => 'Alamat outlet wajib diisi.',
            'telepon.required' => 'Nomor telepon wajib diisi.',
            'jam_operasional.required' => 'Jam operasional wajib diisi.',
            'biaya_antar_default.min' => 'Biaya antar standar tidak boleh negatif.',
            'catatan_nota.required' => 'Catatan kaki nota wajib diisi.',
        ]);

        $outlet = PengaturanOutlet::first();
        if ($outlet) {
            $outlet->update($data);
        } else {
            PengaturanOutlet::create($data);
        }

        ActivityLogger::catat(
            $request->user()->id,
            'pengaturan',
            'ubah_profil',
            'OUTLET',
            'Profil outlet diperbarui menjadi ' . $data['nama_outlet'] . ' (' . $data['kota'] . ').'
        );

        return back()->with('success', 'Profil outlet berhasil disimpan.');
    }
}
