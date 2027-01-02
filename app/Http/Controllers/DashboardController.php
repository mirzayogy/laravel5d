<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Kos;
use App\Models\Pembayaran;
use App\Models\Penghuni;
use App\Models\Tagihan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const BELUM_LUNAS = ['belum_bayar', 'sebagian', 'terlambat'];

    public function index(Request $request): View
    {
        $user = $request->user();

        if (! $user->isStaf()) {
            return view('dashboard-penghuni', [
                'tagihanBelumLunas' => Tagihan::untuk($user)->whereIn('status', self::BELUM_LUNAS)->orderBy('jatuh_tempo')->get(),
            ]);
        }

        $statusKamar = Kamar::untuk($user)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('dashboard', [
            'jumlahKos' => Kos::untuk($user)->count(),
            'jumlahPenghuni' => Penghuni::untuk($user)->count(),
            'tagihanBelumLunas' => Tagihan::untuk($user)->whereIn('status', self::BELUM_LUNAS)->count(),
            'statusKamar' => collect(Kamar::STATUS)->mapWithKeys(fn (string $status) => [ucfirst($status) => $statusKamar[$status] ?? 0]),
            'pendapatan' => $this->pendapatanBulanan($user),
        ]);
    }

    /**
     * Total pembayaran valid per bulan selama 6 bulan terakhir; bulan tanpa pembayaran bernilai 0.
     *
     * @return Collection<string, float>
     */
    private function pendapatanBulanan(User $user): Collection
    {
        $awal = today()->startOfMonth()->subMonths(5);

        $total = Pembayaran::whereHas('tagihan', fn ($query) => $query->untuk($user))
            ->where('status_verifikasi', 'valid')
            ->where('tanggal_bayar', '>=', $awal)
            ->get(['tanggal_bayar', 'jumlah_bayar'])
            ->groupBy(fn (Pembayaran $pembayaran) => $pembayaran->tanggal_bayar->format('Y-m'))
            ->map(fn (Collection $baris) => (float) $baris->sum('jumlah_bayar'));

        return collect(range(0, 5))
            ->map(fn (int $i) => $awal->copy()->addMonths($i))
            ->mapWithKeys(fn ($bulan) => [$bulan->locale('id')->translatedFormat('M Y') => $total[$bulan->format('Y-m')] ?? 0.0]);
    }
}
