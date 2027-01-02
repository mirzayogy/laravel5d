<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\Kamar;
use App\Models\TipeKamar;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class KamarController extends Controller
{
    /**
     * @return array<string, mixed>
     */
    private function aturan(Request $request, ?Kamar $kamar = null): array
    {
        // Status "terisi" diatur oleh transaksi sewa, bukan dipilih manual
        $status = $kamar?->sewa()->where('status', 'aktif')->exists()
            ? ['terisi']
            : array_diff(Kamar::STATUS, ['terisi']);

        return [
            'tipe_kamar_id' => ['required', Rule::in(TipeKamar::untuk($request->user())->pluck('id'))],
            'nomor_kamar' => [
                'required', 'string', 'max:10',
                Rule::unique('kamar')
                    ->where('kos_id', TipeKamar::find($request->input('tipe_kamar_id'))?->kos_id)
                    ->ignore($kamar),
            ],
            'lantai' => ['required', 'integer', 'min:1', 'max:50'],
            'status' => ['required', Rule::in($status)],
            'fasilitas' => ['array'],
            'fasilitas.*' => ['exists:fasilitas,id'],
        ];
    }

    public function index(Request $request): View
    {
        $semuaKamar = Kamar::untuk($request->user())->with('kos', 'tipeKamar', 'fasilitas')->orderBy('kos_id')->orderBy('nomor_kamar')->paginate(10);

        return view('kamar.index', compact('semuaKamar'));
    }

    public function create(): View
    {
        return view('kamar.create', $this->pilihan());
    }

    public function store(Request $request): RedirectResponse
    {
        $this->simpan(new Kamar, $request->validate($this->aturan($request), $this->pesan));

        return redirect()->route('kamar.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function edit(Kamar $kamar): View
    {
        Gate::authorize('update', $kamar);

        return view('kamar.edit', [...$this->pilihan(), 'kamar' => $kamar]);
    }

    public function update(Request $request, Kamar $kamar): RedirectResponse
    {
        Gate::authorize('update', $kamar);

        $this->simpan($kamar, $request->validate($this->aturan($request, $kamar), $this->pesan));

        return redirect()->route('kamar.index')->with('success', 'Kamar berhasil diubah.');
    }

    public function destroy(Kamar $kamar): RedirectResponse
    {
        Gate::authorize('delete', $kamar);

        return $this->hapus($kamar, 'kamar.index', 'Kamar');
    }

    /**
     * Data pilihan untuk combobox dan checkbox pada form.
     *
     * @return array<string, mixed>
     */
    private function pilihan(): array
    {
        return [
            'semuaTipe' => TipeKamar::untuk(Auth::user())->with('kos')->orderBy('kos_id')->orderBy('nama_tipe')->get(),
            'semuaFasilitas' => Fasilitas::orderBy('nama_fasilitas')->get(),
        ];
    }

    /**
     * Simpan kamar beserta fasilitasnya. Kos mengikuti tipe kamar yang dipilih.
     *
     * @param  array<string, mixed>  $data
     */
    private function simpan(Kamar $kamar, array $data): void
    {
        DB::transaction(function () use ($kamar, $data) {
            $kamar->fill(Arr::except($data, 'fasilitas'));
            $kamar->kos_id = TipeKamar::findOrFail($data['tipe_kamar_id'])->kos_id;
            $kamar->save();
            $kamar->fasilitas()->sync($data['fasilitas'] ?? []);
        });
    }
}
