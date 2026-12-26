<?php

namespace App\Http\Controllers;

use App\Http\Requests\ComplaintRequest;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\ComplaintAttachment;
use App\Models\ComplaintStatusHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ComplaintController extends Controller
{
    private const MAX_ATTACHMENTS = 3;

    public function index(Request $request)
    {
        $complaints = Complaint::visibleTo($request->user())
            ->with(['user', 'category'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = $request->q;
                $query->where(function ($sub) use ($keyword) {
                    $sub->where('title', 'like', "%{$keyword}%")
                        ->orWhere('ticket_code', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('category_id'), fn ($query) => $query->where('category_id', $request->category_id))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('complaints.index', [
            'complaints' => $complaints,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('complaints.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(ComplaintRequest $request)
    {
        $complaint = DB::transaction(function () use ($request) {
            $complaint = Complaint::create([
                ...$request->safe()->except('attachments'),
                'user_id' => $request->user()->id,
                'ticket_code' => $this->generateTicketCode(),
                'status' => 'diterima',
            ]);

            // Catat status awal di riwayat
            ComplaintStatusHistory::create([
                'complaint_id' => $complaint->id,
                'changed_by' => $request->user()->id,
                'old_status' => null,
                'new_status' => 'diterima',
                'note' => 'Laporan dibuat',
            ]);

            return $complaint;
        });

        $this->storeAttachments($complaint, $request->file('attachments', []));

        return redirect()->route('complaints.index')
            ->with('success', "Pengaduan {$complaint->ticket_code} berhasil dibuat.");
    }

    public function show(Complaint $complaint)
    {
        Gate::authorize('view', $complaint);

        $complaint->load([
            'user',
            'category',
            'handler',
            'attachments',
            'responses.user',
            'statusHistories.changer',
        ]);

        return view('complaints.show', compact('complaint'));
    }

    public function edit(Complaint $complaint)
    {
        Gate::authorize('update', $complaint);

        return view('complaints.edit', [
            'complaint' => $complaint->load(['user', 'attachments']),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(ComplaintRequest $request, Complaint $complaint)
    {
        $newFiles = $request->file('attachments', []);
        $existing = $complaint->attachments()->count();

        // Total lampiran lama + baru tidak boleh lebih dari batas
        if ($existing + count($newFiles) > self::MAX_ATTACHMENTS) {
            return back()
                ->withInput()
                ->withErrors([
                    'attachments' => 'Total lampiran maksimal ' . self::MAX_ATTACHMENTS
                        . ' foto. Saat ini sudah ada ' . $existing . ' foto.',
                ]);
        }

        $complaint->update($request->safe()->except('attachments'));
        $this->storeAttachments($complaint, $newFiles);

        return redirect()->route('complaints.index')
            ->with('success', "Pengaduan {$complaint->ticket_code} berhasil diperbarui.");
    }

    public function destroy(Complaint $complaint)
    {
        Gate::authorize('delete', $complaint);

        $code = $complaint->ticket_code;
        $complaint->delete(); // soft delete, file foto tetap disimpan

        return redirect()->route('complaints.index')
            ->with('success', "Pengaduan {$code} berhasil dihapus.");
    }

    public function destroyAttachment(Complaint $complaint, ComplaintAttachment $attachment)
    {
        Gate::authorize('update', $complaint);

        // Pastikan lampiran memang milik pengaduan ini
        abort_if($attachment->complaint_id !== $complaint->id, 404);

        Storage::disk('public')->delete($attachment->file_path);
        $attachment->delete();

        return back()->with('success', 'Lampiran berhasil dihapus.');
    }

    private function storeAttachments(Complaint $complaint, array $files): void
    {
        foreach ($files as $file) {
            $name = Str::limit($file->getClientOriginalName(), 250, '');
            $mime = $file->getMimeType();
            $sizeKb = max(1, (int) ceil($file->getSize() / 1024));

            $complaint->attachments()->create([
                'file_path' => $file->store("complaints/{$complaint->id}", 'public'),
                'file_name' => $name,
                'mime_type' => $mime,
                'file_size' => $sizeKb,
            ]);
        }
    }

    private function generateTicketCode(): string
    {
        $prefix = 'ADU-' . now()->format('Ymd') . '-';

        $last = Complaint::withTrashed()
            ->where('ticket_code', 'like', $prefix . '%')
            ->orderByDesc('ticket_code')
            ->value('ticket_code');

        $next = $last ? ((int) substr($last, -4)) + 1 : 1;

        return $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);
    }
}