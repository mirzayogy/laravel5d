<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\ComplaintStatusHistory;
use App\Support\Format;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ComplaintStatusController extends Controller
{
    public function update(Request $request, Complaint $complaint)
    {
        Gate::authorize('changeStatus', $complaint);

        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Format::STATUS))],
            'note' => ['nullable', 'string', 'max:500'],
        ], [
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
            'note.max' => 'Catatan maksimal 500 karakter.',
        ]);

        if ($data['status'] === $complaint->status) {
            return back()->with('error', 'Status tidak berubah. Pilih status yang berbeda dari status saat ini.');
        }

        $admin = $request->user();

        DB::transaction(function () use ($complaint, $data, $admin) {
            $oldStatus = $complaint->status;

            $complaint->update([
                'status' => $data['status'],
                'handled_by' => $complaint->handled_by ?? $admin->id,
                'completed_at' => $data['status'] === 'selesai' ? now() : null,
            ]);

            ComplaintStatusHistory::create([
                'complaint_id' => $complaint->id,
                'changed_by' => $admin->id,
                'old_status' => $oldStatus,
                'new_status' => $data['status'],
                'note' => $data['note'] ?? null,
            ]);
        });

        return redirect()->route('complaints.show', $complaint)
            ->with('success', 'Status pengaduan diubah menjadi ' . Format::statusLabel($data['status']) . '.');
    }
}