<?php

namespace App\Console\Commands;

use App\Models\Complaint;
use App\Support\Format;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CheckStaleComplaints extends Command
{
    protected $signature = 'complaints:check-stale
        {--accepted-days=3 : Batas hari untuk pengaduan berstatus Diterima}
        {--processing-days=7 : Batas hari untuk pengaduan berstatus Diproses}';

    protected $description = 'Cari pengaduan yang menggantung terlalu lama dan simpan hasilnya untuk dashboard admin';

    public function handle(): int
    {
        $acceptedDays = max(0, (int) $this->option('accepted-days'));
        $processingDays = max(0, (int) $this->option('processing-days'));

        // Diterima: dihitung sejak laporan dibuat
        $accepted = Complaint::where('status', 'diterima')
            ->where('created_at', '<', now()->subDays($acceptedDays))
            ->get();

        // Diproses: dihitung sejak terakhir diubah
        $processing = Complaint::where('status', 'diproses')
            ->where('updated_at', '<', now()->subDays($processingDays))
            ->get();

        $items = $accepted->map(fn ($c) => $this->item($c, $c->created_at))
            ->concat($processing->map(fn ($c) => $this->item($c, $c->updated_at)))
            ->sortByDesc('days')
            ->values()
            ->all();

        Cache::forever('complaints.stale', [
            'checked_at' => now()->toIso8601String(),
            'accepted_days' => $acceptedDays,
            'processing_days' => $processingDays,
            'items' => $items,
        ]);

        if (count($items) > 0) {
            Log::warning('Pengaduan menggantung: ' . count($items) . ' laporan perlu ditindaklanjuti.');

            $this->table(
                ['Kode', 'Judul', 'Status', 'Hari'],
                array_map(fn ($i) => [
                    $i['ticket_code'],
                    Str::limit($i['title'], 40),
                    Format::statusLabel($i['status']),
                    $i['days'],
                ], $items)
            );
        }

        $this->info(count($items) . ' pengaduan menggantung.');

        return self::SUCCESS;
    }

    private function item(Complaint $complaint, $since): array
    {
        return [
            'id' => $complaint->id,
            'ticket_code' => $complaint->ticket_code,
            'title' => $complaint->title,
            'status' => $complaint->status,
            'days' => (int) $since->diffInDays(now()),
        ];
    }
}