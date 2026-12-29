<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MahasiswaController extends Controller
{
    private function simpan(Request $request, Mahasiswa $mahasiswa)
    {
        $data = $request->validate([
            'name' => ['required', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email,' . $mahasiswa->user_id],
            'password' => [$mahasiswa->exists ? 'nullable' : 'required', 'min:6'],
            'nim' => ['required', 'max:20', 'unique:mahasiswa,nim,' . $mahasiswa->id],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'dosen_id' => ['required', 'exists:dosen,id'],
        ]);

        DB::transaction(function () use ($data, $mahasiswa) {
            $user = $mahasiswa->user ?? new User(['role' => 'mahasiswa']);
            $user->fill(['name' => $data['name'], 'email' => $data['email']]);
            if (! empty($data['password'])) {
                $user->password = $data['password'];
            }
            $user->save();

            $mahasiswa->fill([
                'user_id' => $user->id,
                'dosen_id' => $data['dosen_id'],
                'nim' => $data['nim'],
                'jenis_kelamin' => $data['jenis_kelamin'],
            ])->save();
        });

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa tersimpan.');
    }

    private function form(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.form', ['mahasiswa' => $mahasiswa, 'semua_dosen' => Dosen::with('user')->get()]);
    }

    public function index()
    {
        return view('mahasiswa.index', ['semua_mahasiswa' => Mahasiswa::with('user', 'dosen.user')->orderBy('nim')->get()]);
    }

    public function create()
    {
        return $this->form(new Mahasiswa);
    }

    public function store(Request $request)
    {
        return $this->simpan($request, new Mahasiswa);
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        return $this->form($mahasiswa);
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        return $this->simpan($request, $mahasiswa);
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->user->delete();

        return back()->with('success', 'Data mahasiswa dihapus.');
    }
}
