<?php

namespace App\Http\Controllers;

use App\Http\Requests\KamarRequest;
use App\Models\Fasilitas;
use App\Models\Kamar;
use App\Models\TipeKamar;
use App\Services\KamarService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class KamarController extends Controller
{
    public function __construct(private KamarService $kamarService) {}

    public function index(Request $request): View
    {
        $semuaKamar = $this->daftar(Kamar::untuk($request->user())->with('kos', 'tipeKamar', 'fasilitas')->orderBy('kos_id')->orderBy('nomor_kamar'), $request);

        return view('kamar.index', compact('semuaKamar'));
    }

    public function create(): View
    {
        return view('kamar.create', $this->pilihan(new Kamar));
    }

    public function store(KamarRequest $request): RedirectResponse
    {
        $this->kamarService->simpan(new Kamar, $request->validated());

        return redirect()->route('kamar.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function edit(Kamar $kamar): View
    {
        Gate::authorize('update', $kamar);

        return view('kamar.edit', [...$this->pilihan($kamar), 'kamar' => $kamar]);
    }

    public function update(KamarRequest $request, Kamar $kamar): RedirectResponse
    {
        $this->kamarService->simpan($kamar, $request->validated());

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
    private function pilihan(Kamar $kamar): array
    {
        return [
            'semuaTipe' => TipeKamar::untuk(Auth::user())->with('kos')->orderBy('kos_id')->orderBy('nama_tipe')->get(),
            'semuaFasilitas' => Fasilitas::orderBy('nama_fasilitas')->get(),
            'semuaStatus' => $kamar->pilihanStatus(),
        ];
    }
}
