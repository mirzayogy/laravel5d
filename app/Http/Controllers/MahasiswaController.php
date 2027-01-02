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
            'password' => ['nullable', 'min:6'],
            'nim' => ['required', 'max:20', 'unique:mahasiswa,nim,' . $mahasiswa->id],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'prodi_id' => ['required', 'exists:prodi,id'],
            'dosen_id' => ['nullable', 'exists:dosen,id', function ($a, $nilai, $gagal) use ($mahasiswa) {
                if (Mahasiswa::where('dosen_id', $nilai)->whereKeyNot($mahasiswa->id ?? 0)->count() >= 5) {
                    $gagal('Dosen ini sudah membimbing 5 mahasiswa.');
                }
            }],
        ]);

        DB::transaction(function () use ($data, $mahasiswa) {
            $user = $mahasiswa->user ?? new User(['role' => 'mahasiswa']);
            $user->fill(['name' => $data['name'], 'email' => $data['email']]);
            if (! $user->exists && empty($data['password'])) {
                $user->password = \App\Models\Prodi::find($data['prodi_id'])->kode_prodi;
            }
            if (! empty($data['password'])) {
                $user->password = $data['password'];
            }
            $user->save();

            $mahasiswa->fill([
                'user_id' => $user->id,
                'dosen_id' => $data['dosen_id'],
                'nim' => $data['nim'],
                'jenis_kelamin' => $data['jenis_kelamin'], 'prodi_id' => $data['prodi_id'],
            ])->save();
        });

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa tersimpan.');
    }

    private function form(Mahasiswa $mahasiswa)
    {
        return view('mahasiswa.form', ['mahasiswa' => $mahasiswa, 'semua_dosen' => Dosen::with('user')->get()]);
    }

    public function index(\Illuminate\Http\Request $request)
    {
        $semua_mahasiswa = Mahasiswa::with('user', 'dosen.user')
            ->when($request->query('q'), fn ($s, $q) => $s->where(fn ($w) => $w->where('nim', 'like', "%$q%")->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%$q%"))))
            ->when($request->query('prodi'), fn ($s, $id) => $s->where('prodi_id', $id))
            ->when($request->query('pembimbing') === 'sudah', fn ($s) => $s->whereNotNull('dosen_id'))
            ->when($request->query('pembimbing') === 'belum', fn ($s) => $s->whereNull('dosen_id'))
            ->orderBy('nim')->paginate(20)->withQueryString();
        $prodi = \App\Models\Prodi::orderBy('nama_prodi')->get();

        return view('mahasiswa.index', compact('semua_mahasiswa', 'prodi'));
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
