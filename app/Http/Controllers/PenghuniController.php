<?php

namespace App\Http\Controllers;

use App\Models\Penghuni;
use App\Models\User;
use App\Services\BerkasService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenghuniController extends Controller
{
    public function __construct(private BerkasService $berkas) {}

    private const KOLOM_USER = ['name', 'email', 'no_hp', 'password'];

    /**
     * @return array<string, mixed>
     */
    private function aturan(?Penghuni $penghuni = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($penghuni?->user_id)],
            'no_hp' => ['required', 'string', 'max:20'],
            'password' => [$penghuni ? 'nullable' : 'required', 'string', 'min:8'],
            'nik' => ['required', 'digits:16', Rule::unique('penghuni')->ignore($penghuni)],
            'foto_ktp' => ['nullable', ...BerkasService::ATURAN_FOTO],
            'pekerjaan' => ['nullable', 'string', 'max:50'],
            'kontak_darurat_nama' => ['nullable', 'string', 'max:100'],
            'kontak_darurat_hp' => ['nullable', 'string', 'max:20'],
        ];
    }

    public function index(Request $request): View
    {
        $semuaPenghuni = $this->daftar(Penghuni::untuk($request->user())->with('user')->latest('id'), $request);

        return view('penghuni.index', compact('semuaPenghuni'));
    }

    public function create(): View
    {
        return view('penghuni.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->aturan(), $this->pesan, ['name' => 'nama']);
        $data = $this->simpanKtp($request, $data);

        // Akun login dan profil penghuni disimpan bersama: gagal satu, batal semua
        DB::transaction(function () use ($data) {
            $user = User::create([...Arr::only($data, self::KOLOM_USER), 'role' => 'penghuni']);
            $user->penghuni()->create(Arr::except($data, self::KOLOM_USER));
        });

        return redirect()->route('penghuni.index')->with('success', 'Penghuni berhasil ditambahkan.');
    }

    public function edit(Penghuni $penghuni): View
    {
        Gate::authorize('update', $penghuni);

        return view('penghuni.edit', compact('penghuni'));
    }

    public function update(Request $request, Penghuni $penghuni): RedirectResponse
    {
        Gate::authorize('update', $penghuni);

        $data = $request->validate($this->aturan($penghuni), $this->pesan, ['name' => 'nama']);
        $data = $this->simpanKtp($request, $data);
        $ktpLama = $penghuni->foto_ktp;

        DB::transaction(function () use ($data, $penghuni) {
            // Password kosong berarti tidak diganti
            $penghuni->user->update(array_filter(Arr::only($data, self::KOLOM_USER), fn ($nilai) => filled($nilai)));
            $penghuni->update(Arr::except($data, self::KOLOM_USER));
        });

        if (isset($data['foto_ktp'])) {
            $this->berkas->hapus($ktpLama);
        }

        return redirect()->route('penghuni.index')->with('success', 'Penghuni berhasil diubah.');
    }

    public function destroy(Penghuni $penghuni): RedirectResponse
    {
        Gate::authorize('delete', $penghuni);

        return $this->hapus($penghuni, 'penghuni.index', 'Penghuni');
    }

    /**
     * Ganti file KTP yang diunggah dengan path penyimpanannya.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function simpanKtp(Request $request, array $data): array
    {
        unset($data['foto_ktp']);

        if ($request->hasFile('foto_ktp')) {
            $data['foto_ktp'] = $this->berkas->simpan($request->file('foto_ktp'), 'ktp');
        }

        return $data;
    }
}
