<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\ComplaintResponse;
use App\Models\User;
use Illuminate\Http\Request;

class ComplaintResponseController extends Controller
{
    public function store(Request $request, Complaint $complaint)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'message.required' => 'Isi tanggapan wajib diisi.',
            'message.max' => 'Tanggapan maksimal 2000 karakter.',
        ]);

        // Sementara: admin pertama. Setelah login dibuat, diganti dengan auth()->user()
        $author = User::where('role', 'admin')->orderBy('id')->first();

        if (! $author) {
            return back()->with('error', 'Belum ada akun admin. Jalankan seeder terlebih dahulu.');
        }

        $complaint->responses()->create([
            'user_id' => $author->id,
            'message' => $data['message'],
        ]);

        return redirect()->route('complaints.show', $complaint)
            ->with('success', 'Tanggapan berhasil ditambahkan.');
    }

    public function destroy(Complaint $complaint, ComplaintResponse $response)
    {
        // Pastikan tanggapan memang milik pengaduan ini
        abort_if($response->complaint_id !== $complaint->id, 404);

        $response->delete();

        return redirect()->route('complaints.show', $complaint)
            ->with('success', 'Tanggapan berhasil dihapus.');
    }
}