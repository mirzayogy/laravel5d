<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q'));
        $member = $request->query('member');

        $pelanggans = Pelanggan::with('kartuMember')
            ->withCount('transaksis')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('kode_pelanggan', 'like', "%{$search}%")
                        ->orWhere('no_hp', 'like', "%{$search}%");
                });
            })
            ->when($member === 'ya', fn ($q) => $q->has('kartuMember'))
            ->when($member === 'tidak', fn ($q) => $q->doesntHave('kartuMember'))
            ->orderBy('kode_pelanggan')
            ->paginate(10)
            ->withQueryString();

        return view('pelanggan.index', compact('pelanggans', 'search', 'member'));
    }

    public function create()
    {
        return view('pelanggan.create');
    }

    public function store(Request $request)
    {
        $data = $this->validatePelanggan($request);

        DB::transaction(function () use ($request, $data) {
            if (empty($data['kode_pelanggan'])) {
                $nextId = (Pelanggan::max('id') ?? 0) + 1;
                $data['kode_pelanggan'] = 'PLG-' . str_pad((string) $nextId, 4, '0', STR_PAD_LEFT);
            }

            $pelanggan = Pelanggan::create([
                'kode_pelanggan' => $data['kode_pelanggan'],
                'nama' => $data['nama'],
                'no_hp' => $data['no_hp'],
                'alamat' => $data['alamat'] ?? null,
            ]);

            if ($request->boolean('aktifkan_member')) {
                $pelanggan->kartuMember()->create($this->extractMemberData($request, $pelanggan));
            }
        });

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    public function show(Pelanggan $pelanggan)
    {
        $pelanggan->load([
            'user',
            'kartuMember',
            'transaksis' => fn ($q) => $q->latest('tgl_masuk')->latest('id'),
            'pembayarans' => fn ($q) => $q->latest('tgl_bayar'),
        ]);

        return view('pelanggan.show', compact('pelanggan'));
    }

    public function edit(Pelanggan $pelanggan)
    {
        $pelanggan->load('kartuMember');

        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $data = $this->validatePelanggan($request, $pelanggan->id);

        DB::transaction(function () use ($request, $data, $pelanggan) {
            $pelanggan->update([
                'kode_pelanggan' => $data['kode_pelanggan'] ?: $pelanggan->kode_pelanggan,
                'nama' => $data['nama'],
                'no_hp' => $data['no_hp'],
                'alamat' => $data['alamat'] ?? null,
            ]);

            if ($request->boolean('aktifkan_member')) {
                $memberData = $this->extractMemberData($request, $pelanggan);
                if ($pelanggan->kartuMember) {
                    $pelanggan->kartuMember->update($memberData);
                } else {
                    $pelanggan->kartuMember()->create($memberData);
                }
            } elseif ($pelanggan->kartuMember) {
                $pelanggan->kartuMember->delete();
            }
        });

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        if ($pelanggan->transaksis()->exists()) {
            return back()->with('error', 'Pelanggan tidak dapat dihapus karena masih memiliki riwayat transaksi.');
        }

        $pelanggan->delete();

        return redirect()->route('pelanggan.index')
            ->with('success', 'Data pelanggan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePelanggan(Request $request, ?int $ignoreId = null): array
    {
        $suffix = $ignoreId ? ',' . $ignoreId : '';

        return $request->validate([
            'kode_pelanggan' => ['nullable', 'string', 'max:20', 'unique:pelanggans,kode_pelanggan' . $suffix],
            'nama' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'max:20', 'unique:pelanggans,no_hp' . $suffix],
            'alamat' => ['nullable', 'string'],
            'member_level' => ['nullable', 'in:reguler,silver,gold'],
            'member_diskon' => ['nullable', 'integer', 'min:0', 'max:50'],
            'member_poin' => ['nullable', 'integer', 'min:0'],
            'member_berlaku_hingga' => ['nullable', 'date'],
        ], [
            'kode_pelanggan.unique' => 'Kode pelanggan sudah digunakan.',
            'nama.required' => 'Nama pelanggan wajib diisi.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.unique' => 'Nomor HP sudah terdaftar.',
            'member_diskon.max' => 'Diskon member maksimal 50%.',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function extractMemberData(Request $request, Pelanggan $pelanggan): array
    {
        $level = $request->input('member_level', 'reguler');
        $defaultDiskon = match ($level) {
            'gold' => 15,
            'silver' => 10,
            default => 0,
        };

        return [
            'nomor_kartu' => $pelanggan->kartuMember?->nomor_kartu
                ?? 'MBR-' . now()->format('Ym') . str_pad((string) $pelanggan->id, 3, '0', STR_PAD_LEFT),
            'level' => $level,
            'diskon_persen' => $request->filled('member_diskon') ? (int) $request->input('member_diskon') : $defaultDiskon,
            'poin' => (int) $request->input('member_poin', $pelanggan->kartuMember?->poin ?? 0),
            'berlaku_hingga' => $request->input('member_berlaku_hingga') ?: now()->addYear()->toDateString(),
        ];
    }
}
