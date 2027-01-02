<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Sewa;
use App\Models\Tagihan;
use App\Services\SewaService;
use App\Services\TagihanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SewaController extends Controller
{
    private const NAMA_KOLOM = [
        'kamar_id' => 'kamar',
        'penghuni_id' => 'penghuni',
        'tagihan' => 'rincian tagihan',
        'tagihan.*.jenis' => 'jenis',
        'tagihan.*.periode' => 'periode',
        'tagihan.*.jumlah' => 'jumlah',
        'tagihan.*.jatuh_tempo' => 'jatuh tempo',
    ];

    public function __construct(private SewaService $sewaService, private TagihanService $tagihanService) {}

    public function index(Request $request): View
    {
        $semuaSewa = Sewa::untuk($request->user())
            ->with('penghuni.user', 'kamar.kos')
            ->withSum('tagihan', 'jumlah')
            ->latest('id')
            ->paginate(10);

        return view('sewa.index', compact('semuaSewa'));
    }

    public function create(Request $request): View
    {
        return view('sewa.create', [
            'semuaPenghuni' => Penghuni::untuk($request->user())->with('user')->get()->sortBy('user.name'),
            'semuaKamar' => Kamar::untuk($request->user())->with('kos', 'tipeKamar')->where('status', 'kosong')->orderBy('kos_id')->orderBy('nomor_kamar')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'penghuni_id' => ['required', Rule::in(Penghuni::untuk($request->user())->pluck('id'))],
            'kamar_id' => ['required', Rule::in(Kamar::untuk($request->user())->pluck('id'))],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after:tanggal_mulai'],
            'periode' => ['required', Rule::in(Sewa::PERIODE)],
            'perpanjang_otomatis' => ['sometimes', 'boolean'],
            'tagihan' => ['required', 'array', 'min:1'],
            ...collect($this->aturanTagihan())->mapWithKeys(fn (array $aturan, string $kolom) => ["tagihan.*.{$kolom}" => $aturan])->all(),
        ], $this->pesan, self::NAMA_KOLOM);

        $sewa = $this->sewaService->buat($data);

        return redirect()->route('sewa.show', $sewa)->with('success', 'Sewa dan tagihannya berhasil disimpan.');
    }

    public function show(Sewa $sewa): View
    {
        Gate::authorize('view', $sewa);

        $sewa->load('penghuni.user', 'kamar.kos', 'kamar.tipeKamar', 'tagihan.pembayaran');

        return view('sewa.show', compact('sewa'));
    }

    public function tambahTagihan(Request $request, Sewa $sewa): RedirectResponse
    {
        Gate::authorize('update', $sewa);

        $this->tagihanService->tambah($sewa, $request->validate($this->aturanTagihan(), $this->pesan));

        return back()->with('success', 'Tagihan berhasil ditambahkan.');
    }

    public function akhiri(Request $request, Sewa $sewa): RedirectResponse
    {
        Gate::authorize('update', $sewa);

        $data = $request->validate(['status' => ['required', Rule::in(['selesai', 'diputus'])]], $this->pesan);

        $this->sewaService->akhiri($sewa, $data['status']);

        return back()->with('success', 'Sewa berakhir dan kamar kembali kosong.');
    }

    /**
     * @return array<string, mixed>
     */
    private function aturanTagihan(): array
    {
        return [
            'jenis' => ['required', Rule::in(Tagihan::JENIS)],
            'periode' => ['required', 'date_format:Y-m'],
            'jumlah' => ['required', 'numeric', 'gt:0', 'max:999999999'],
            'jatuh_tempo' => ['required', 'date'],
        ];
    }
}
