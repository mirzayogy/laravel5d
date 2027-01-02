<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KosController extends Controller
{
    /**
     * @return array<string, mixed>
     */
    private function aturan(): array
    {
        return [
            'pemilik_id' => ['required', Rule::in($this->semuaPemilik()->pluck('id'))],
            'nama_kos' => ['required', 'string', 'max:100'],
            'alamat' => ['required', 'string', 'max:255'],
            'kota' => ['required', 'string', 'max:50'],
            'jenis' => ['required', Rule::in(Kos::JENIS)],
            'peraturan' => ['nullable', 'string', 'max:2000'],
            'no_rekening' => ['nullable', 'string', 'max:50'],
        ];
    }

    public function index(Request $request): View
    {
        $semuaKos = $this->daftar(Kos::untuk($request->user())->with('pemilik')->withCount('kamar')->orderBy('nama_kos'), $request);

        return view('kos.index', compact('semuaKos'));
    }

    public function create(): View
    {
        return view('kos.create', $this->pilihan());
    }

    public function store(Request $request): RedirectResponse
    {
        Kos::create($request->validate($this->aturan(), $this->pesan));

        return redirect()->route('kos.index')->with('success', 'Kos berhasil ditambahkan.');
    }

    public function edit(Kos $kos): View
    {
        Gate::authorize('update', $kos);

        return view('kos.edit', [...$this->pilihan(), 'kos' => $kos]);
    }

    public function update(Request $request, Kos $kos): RedirectResponse
    {
        Gate::authorize('update', $kos);

        $kos->update($request->validate($this->aturan(), $this->pesan));

        return redirect()->route('kos.index')->with('success', 'Kos berhasil diubah.');
    }

    public function destroy(Kos $kos): RedirectResponse
    {
        Gate::authorize('delete', $kos);

        return $this->hapus($kos, 'kos.index', 'Kos');
    }

    /**
     * Data pilihan untuk combobox dan checkbox pada form.
     *
     * @return array<string, mixed>
     */
    private function pilihan(): array
    {
        return ['semuaPemilik' => $this->semuaPemilik()];
    }

    /**
     * Pemilik hanya dapat mendaftarkan kos atas namanya sendiri.
     *
     * @return Collection<int, User>
     */
    private function semuaPemilik(): Collection
    {
        $user = Auth::user();

        return User::where('role', 'pemilik')
            ->when($user->role === 'pemilik', fn ($query) => $query->whereKey($user->id))
            ->orderBy('name')
            ->get();
    }
}
