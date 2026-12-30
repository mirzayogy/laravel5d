<?php

namespace App\Providers;

use App\Models\{Booking, Dosen, Revisi};
use App\Notifications\Info;
use Illuminate\Support\ServiceProvider;

class NotifikasiServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        \Illuminate\Support\Facades\View::composer('layouts.components.nav', fn () => \Illuminate\Support\Facades\Artisan::call('antre:pengingat'));

        \App\Models\Mahasiswa::saved(function ($m) {
            if ($m->dosen_id && ($m->wasRecentlyCreated || $m->wasChanged('dosen_id'))) {
                $m->user->notify(new Info("Dosen pembimbingmu: {$m->dosen->user->name}"));
                $m->dosen->user->notify(new Info("Mahasiswa bimbingan baru: {$m->user->name}"));
            }
        });

        \App\Models\Jadwal::created(function ($j) {
            \App\Models\Mahasiswa::with('user')->where('dosen_id', $j->dosen_id)->get()->each(fn ($m) => $m->user->notify(new Info("Jadwal bimbingan baru: {$j->tanggal->format('d/m/Y')}, silakan booking.")));
        });

        \Illuminate\Support\Facades\Event::listen(\Illuminate\Auth\Events\Login::class, fn ($e) => $e->user->forceFill(['last_login_at' => now()])->saveQuietly());

        Booking::created(function (Booking $b) {
            Dosen::find($b->jadwal->dosen_id)->user->notify(new Info("Booking baru dari {$b->mahasiswa->user->name}: {$b->topik}"));
        });

        Booking::updated(function (Booking $b) {
            if ($b->wasChanged('status') && in_array($b->status, ['disetujui', 'ditolak', 'selesai'])) {
                $b->mahasiswa->user->notify(new Info("Booking \"{$b->topik}\" {$b->status}. {$b->alasan}"));
            }
        });

        Revisi::saved(function (Revisi $r) {
            if ($r->wasRecentlyCreated || $r->wasChanged()) {
                $b = Booking::find($r->booking_id);
                $b->mahasiswa->user->notify(new Info("Catatan baru untuk \"{$b->topik}\" ({$r->status})"));
            }
        });
    }
}
