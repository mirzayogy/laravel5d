<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\ComplaintResponse;
use App\Models\ComplaintStatusHistory;
use App\Models\User;
use Illuminate\Database\Seeder;

class ComplaintSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $users = User::where('role', 'user')->get();
        $categories = Category::all();
        $statuses = ['diterima', 'diproses', 'selesai'];

        foreach (range(1, 15) as $i) {
            $status = $statuses[array_rand($statuses)];

            $complaint = Complaint::create([
                'user_id' => $users->random()->id,
                'category_id' => $categories->random()->id,
                'ticket_code' => 'ADU-' . now()->format('Ymd') . '-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'title' => "Contoh pengaduan $i",
                'description' => 'Ini adalah deskripsi contoh pengaduan untuk keperluan pengujian.',
                'location' => 'Gedung A, Lantai ' . rand(1, 4),
                'incident_date' => now()->subDays(rand(1, 14)),
                'status' => $status,
                'is_anonymous' => (bool) rand(0, 1),
                'handled_by' => $status === 'diterima' ? null : $admin->id,
                'completed_at' => $status === 'selesai' ? now() : null,
            ]);

            // Riwayat status selalu dimulai dari "diterima"
            ComplaintStatusHistory::create([
                'complaint_id' => $complaint->id,
                'changed_by' => $admin->id,
                'old_status' => null,
                'new_status' => 'diterima',
                'note' => 'Laporan diterima',
            ]);

            if ($status !== 'diterima') {
                ComplaintStatusHistory::create([
                    'complaint_id' => $complaint->id,
                    'changed_by' => $admin->id,
                    'old_status' => 'diterima',
                    'new_status' => 'diproses',
                    'note' => 'Laporan sedang diproses',
                ]);

                ComplaintResponse::create([
                    'complaint_id' => $complaint->id,
                    'user_id' => $admin->id,
                    'message' => 'Laporan Anda sedang kami tindak lanjuti.',
                ]);
            }

            if ($status === 'selesai') {
                ComplaintStatusHistory::create([
                    'complaint_id' => $complaint->id,
                    'changed_by' => $admin->id,
                    'old_status' => 'diproses',
                    'new_status' => 'selesai',
                    'note' => 'Laporan telah diselesaikan',
                ]);
            }
        }
    }
}