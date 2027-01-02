<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use App\Models\TipeKamar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TipeKamarController extends Controller
{
    /**
     * @return array<string, mixed>
     */
    private function aturan(Request $request, ?TipeKamar $tipeKamar = null): array
    {
        return [
            'kos_id' => ['required', Rule::in(Kos::untuk($request->user())->pluck('id'))],
            'nama_tipe' => [
                'required', 'string', 'max:50',
                Rule::unique('tipe_kamar')->where('kos_id', $request->input('kos_id'))->ignore($tipeKamar),
            ],
            'harga_bulanan' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'harga_harian' => ['nullable', 'numeric', 'min:0', 'max:999999999'],
            'deposit' => ['required', 'numeric', 'min:0', 'max:999999999'],
            'luas_m2' => ['nullable', 'integer', 'min:1', 'max:1000'],
        ];
    }

    public function index(Request $request): View
    {
        $semuaTipe = $this->daftar(TipeKamar::untuk($request->user())->with('kos')->withCount('kamar')->orderBy('kos_id')->orderBy('nama_tipe'), $request);

        return view('tipe-kamar.index', compact('semuaTipe'));
    }

    public function create(): View
    {
        return view('tipe-kamar.create', $this->pilihan());
    }

    public function store(Request $request): RedirectResponse
    {
        TipeKamar::create($request->validate($this->aturan($request), $this->pesan));

        return redirect()->route('tipe-kamar.index')->with('success', 'Tipe kamar berhasil ditambahkan.');
    }

    public function edit(TipeKamar $tipeKamar): View
    {
        Gate::authorize('update', $tipeKamar);

        return view('tipe-kamar.edit', [...$this->pilihan(), 'tipeKamar' => $tipeKamar]);
    }

    public function update(Request $request, TipeKamar $tipeKamar): RedirectResponse
    {
        Gate::authorize('update', $tipeKamar);

        // Kos tidak boleh pindah bila tipe ini sudah dipakai kamar, agar kamar tetap berada di kos yang sama
        if ($request->integer('kos_id') !== $tipeKamar->kos_id && $tipeKamar->kamar()->exists()) {
            return back()->withInput()->withErrors(['kos_id' => 'Kos tidak dapat diganti karena tipe ini sudah dipakai kamar.']);
        }

        $tipeKamar->update($request->validate($this->aturan($request, $tipeKamar), $this->pesan));

        return redirect()->route('tipe-kamar.index')->with('success', 'Tipe kamar berhasil diubah.');
    }

    public function destroy(TipeKamar $tipeKamar): RedirectResponse
    {
        Gate::authorize('delete', $tipeKamar);

        return $this->hapus($tipeKamar, 'tipe-kamar.index', 'Tipe kamar');
    }

    /**
     * Data pilihan untuk combobox dan checkbox pada form.
     *
     * @return array<string, mixed>
     */
    private function pilihan(): array
    {
        return ['semuaKos' => Kos::untuk(Auth::user())->orderBy('nama_kos')->get()];
    }
}
