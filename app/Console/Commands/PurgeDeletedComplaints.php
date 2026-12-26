<?php

namespace App\Console\Commands;

use App\Models\Complaint;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PurgeDeletedComplaints extends Command
{
    protected $signature = 'complaints:purge-deleted
        {--days=30 : Hapus permanen pengaduan yang dihapus lebih dari N hari lalu}';

    protected $description = 'Hapus permanen pengaduan (soft delete) yang sudah lama beserta file lampirannya';

    public function handle(): int
    {
        $days = max(0, (int) $this->option('days'));

        $complaints = Complaint::onlyTrashed()
            ->where('deleted_at', '<', now()->subDays($days))
            ->get();

        if ($complaints->isEmpty()) {
            $this->info("Tidak ada pengaduan yang dihapus lebih dari {$days} hari.");

            return self::SUCCESS;
        }

        foreach ($complaints as $complaint) {
            // Hapus semua foto milik pengaduan ini
            Storage::disk('public')->deleteDirectory("complaints/{$complaint->id}");

            // Lampiran, tanggapan, dan riwayat status ikut terhapus lewat cascade di database
            $complaint->forceDelete();
        }

        $this->info($complaints->count() . ' pengaduan dihapus permanen.');

        return self::SUCCESS;
    }
}