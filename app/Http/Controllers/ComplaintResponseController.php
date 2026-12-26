<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\ComplaintResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ComplaintResponseController extends Controller
{
    public function store(Request $request, Complaint $complaint)
    {
        Gate::authorize('respond', $complaint);

        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'message.required' => 'Isi tanggapan wajib diisi.',
            'message.max' => 'Tanggapan maksimal 2000 karakter.',
        ]);

        $complaint->responses()->create([
            'user_id' => $request->user()->id,
            'message' => $data['message'],
        ]);

        return redirect()->route('complaints.show', $complaint)
            ->with('success', 'Tanggapan berhasil ditambahkan.');
    }

    public function destroy(Request $request, Complaint $complaint, ComplaintResponse $response)
    {
        Gate::authorize('respond', $complaint);

        // Pastikan tanggapan memang milik pengaduan ini
        abort_if($response->complaint_id !== $complaint->id, 404);

        // Admin boleh menghapus semua tanggapan, user hanya tanggapannya sendiri
        abort_unless(
            $request->user()->isAdmin() || $response->user_id === $request->user()->id,
            403
        );

        $response->delete();

        return redirect()->route('complaints.show', $complaint)
            ->with('success', 'Tanggapan berhasil dihapus.');
    }
}