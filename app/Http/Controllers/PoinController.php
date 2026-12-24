<?php

namespace App\Http\Controllers;

use App\Models\KartuMember;
use App\Models\PoinMutasi;
use App\Models\Promo;
use App\Support\ActivityLogger;
use App\Support\NotifikasiHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PoinController extends Controller
{
    /**
     * @var array<string, array{label: string, poin: int, nilai: int, min_transaksi: int}>
     */
    public const PAKET_TUKAR = [
        'voucher_10k' => [
            'label' => 'Voucher Diskon Rp 10.000',
            'poin' => 20,
            'nilai' => 10000,
            'min_transaksi' => 25000,
        ],
        'voucher_25k' => [
            'label' => 'Voucher Diskon Rp 25.000',
            'poin' => 40,
            'nilai' => 25000,
            'min_transaksi' => 50000,
        ],
        'voucher_50k' => [
            'label' => 'Voucher Diskon Rp 50.000',
            'poin' => 75,
            'nilai' => 50000,
            'min_transaksi' => 100000,
        ],
    ];

    public function index(Request $request)
    {
        $user = $request->user();
        $paketTukar = self::PAKET_TUKAR;

        if ($user->isPelanggan()) {
            $kartu = $user->pelanggan?->kartuMember;
            $mutasis = $kartu
                ? PoinMutasi::with(['transaksi', 'user'])
                    ->where('kartu_member_id', $kartu->id)
                    ->latest('id')
                    ->paginate(10)
                : collect();

            return view('poin.index', compact('kartu', 'mutasis', 'paketTukar'));
        }

        $search = trim((string) $request->query('q'));
        $jenis = $request->query('jenis');

        $members = KartuMember::with('pelanggan')
            ->when($search !== '', function ($q) use ($search) {
                $q->where('nomor_kartu', 'like', "%{$search}%")
                    ->orWhereHas('pelanggan', fn ($p) => $p->where('nama', 'like', "%{$search}%"));
            })
            ->orderByDesc('poin')
            ->get();

        $mutasis = PoinMutasi::with(['kartuMember.pelanggan', 'transaksi', 'user'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('keterangan', 'like', "%{$search}%")
                        ->orWhereHas('kartuMember', function ($k) use ($search) {
                            $k->where('nomor_kartu', 'like', "%{$search}%")
                                ->orWhereHas('pelanggan', fn ($p) => $p->where('nama', 'like', "%{$search}%"));
                        });
                });
            })
            ->when($jenis, fn ($q) => $q->where('jenis', $jenis))
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        return view('poin.index', compact('members', 'mutasis', 'paketTukar', 'search', 'jenis'));
    }

    public function tukar(Request $request)
    {
        $user = $request->user();

        $rules = [
            'paket' => ['required', 'in:' . implode(',', array_keys(self::PAKET_TUKAR))],
        ];

        if ($user->isStaff()) {
            $rules['kartu_member_id'] = ['required', 'exists:kartu_members,id'];
        } else {
            $rules['kartu_member_id'] = ['nullable', 'exists:kartu_members,id'];
        }

        $data = $request->validate($rules, [
            'paket.required' => 'Paket penukaran wajib dipilih.',
            'paket.in' => 'Paket penukaran tidak valid.',
            'kartu_member_id.required' => 'Kartu member wajib dipilih.',
        ]);

        if ($user->isPelanggan()) {
            $ownKartu = $user->pelanggan?->kartuMember;
            if (! $ownKartu) {
                return back()->with('error', 'Akun Anda belum memiliki kartu member aktif.');
            }
            if (! empty($data['kartu_member_id']) && (int) $data['kartu_member_id'] !== (int) $ownKartu->id) {
                abort(403, 'Anda tidak dapat menukar poin milik member lain.');
            }
            $kartuId = (int) $ownKartu->id;
        } else {
            $kartuId = (int) $data['kartu_member_id'];
        }

        $paket = self::PAKET_TUKAR[$data['paket']];

        $result = DB::transaction(function () use ($kartuId, $paket, $user) {
            $kartu = KartuMember::with('pelanggan')->whereKey($kartuId)->lockForUpdate()->firstOrFail();

            if (! $kartu->isAktif()) {
                return ['error' => 'Kartu member sudah tidak aktif.'];
            }

            if ((int) $kartu->poin < $paket['poin']) {
                return ['error' => 'Saldo poin tidak mencukupi untuk paket ini.'];
            }

            $kartu->decrement('poin', $paket['poin']);
            $kartu->refresh();

            $kodePromo = $this->generateKodeVoucher();

            Promo::create([
                'kode' => $kodePromo,
                'nama' => $paket['label'] . ' (' . $kartu->nomor_kartu . ')',
                'tipe' => 'nominal',
                'nilai' => $paket['nilai'],
                'min_transaksi' => $paket['min_transaksi'],
                'kuota' => 1,
                'terpakai' => 0,
                'berlaku_mulai' => today()->toDateString(),
                'berlaku_hingga' => today()->addDays(30)->toDateString(),
                'is_aktif' => true,
            ]);

            PoinMutasi::create([
                'kartu_member_id' => $kartu->id,
                'transaksi_id' => null,
                'user_id' => $user->id,
                'jenis' => 'penukaran',
                'poin' => -$paket['poin'],
                'saldo_setelah' => (int) $kartu->poin,
                'keterangan' => 'Tukar poin ke voucher ' . $kodePromo,
            ]);

            ActivityLogger::catat(
                $user->id,
                'poin',
                'tukar_poin',
                $kodePromo,
                $kartu->pelanggan->nama . ' menukar ' . $paket['poin'] . ' poin menjadi voucher ' . $kodePromo . '.'
            );

            NotifikasiHelper::kirim(
                $kartu->pelanggan?->user_id,
                'Voucher Poin Tersedia',
                'Kode voucher ' . $kodePromo . ' siap dipakai (berlaku 30 hari).',
                route('poin.index', [], false),
                'poin'
            );

            return ['kode' => $kodePromo];
        });

        if (isset($result['error'])) {
            return back()->with('error', $result['error']);
        }

        return back()->with('success', 'Penukaran berhasil. Gunakan kode voucher ' . $result['kode'] . ' saat transaksi (berlaku 30 hari).');
    }

    private function generateKodeVoucher(): string
    {
        do {
            $kode = 'POIN-' . strtoupper(Str::random(6));
        } while (Promo::where('kode', $kode)->exists());

        return $kode;
    }
}
