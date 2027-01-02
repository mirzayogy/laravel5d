<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DosenController extends Controller
{
    private function simpan(Request $request, Dosen $dosen)
    {
        $data = $request->validate([
            'name' => ['required', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email,' . $dosen->user_id],
            'password' => ['nullable', 'min:6'],
            'nidn' => ['required', 'max:20', 'unique:dosen,nidn,' . $dosen->id],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'prodi_id' => ['required', 'exists:prodi,id'],
        ]);

        DB::transaction(function () use ($data, $dosen) {
            $user = $dosen->user ?? new User(['role' => 'dosen']);
            $user->fill(['name' => $data['name'], 'email' => $data['email']]);
            if (! $user->exists && empty($data['password'])) {
                $user->password = $data['nidn'];
            }
            if (! empty($data['password'])) {
                $user->password = $data['password'];
            }
            $user->save();

            $dosen->fill(['user_id' => $user->id, 'nidn' => $data['nidn'], 'jenis_kelamin' => $data['jenis_kelamin'], 'prodi_id' => $data['prodi_id']])->save();
        });

        return redirect()->route('dosen.index')->with('success', 'Data dosen tersimpan.');
    }

    public function index(\Illuminate\Http\Request $request)
    {
        $semua_dosen = Dosen::with('user')
            ->when($request->query('q'), fn ($s, $q) => $s->where(fn ($w) => $w->where('nidn', 'like', "%$q%")->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%$q%"))))
            ->when($request->query('prodi'), fn ($s, $id) => $s->where('prodi_id', $id))
            ->orderBy('nidn')->paginate(20)->withQueryString();

        return view('dosen.index', compact('semua_dosen'));
    }

    public function create()
    {
        return view('dosen.form', ['dosen' => new Dosen]);
    }

    public function store(Request $request)
    {
        return $this->simpan($request, new Dosen);
    }

    public function edit(Dosen $dosen)
    {
        return view('dosen.form', compact('dosen'));
    }

    public function update(Request $request, Dosen $dosen)
    {
        return $this->simpan($request, $dosen);
    }

    public function destroy(Dosen $dosen)
    {
        if (DB::table('mahasiswa')->where('dosen_id', $dosen->id)->exists()) {
            return back()->with('success', 'Tidak bisa dihapus: dosen masih punya mahasiswa bimbingan.');
        }

        $dosen->user->delete();

        return back()->with('success', 'Data dosen dihapus.');
    }
}
