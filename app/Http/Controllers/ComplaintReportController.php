<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Complaint;
use App\Support\Format;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Spipu\Html2Pdf\Html2Pdf;

class ComplaintReportController extends Controller
{
    // Rekap pengaduan (khusus admin, dibatasi di routes)
    public function rekap(Request $request)
    {
        $filter = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(array_keys(Format::STATUS))],
            'category_id' => ['nullable', 'exists:categories,id'],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ], [
            'status.in' => 'Status tidak valid.',
            'category_id.exists' => 'Kategori tidak valid.',
            'dari.date' => 'Tanggal awal tidak valid.',
            'sampai.date' => 'Tanggal akhir tidak valid.',
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);

        $complaints = Complaint::with(['user', 'category'])
            ->when($filter['q'] ?? null, function ($query, $keyword) {
                $query->where(function ($sub) use ($keyword) {
                    $sub->where('title', 'like', "%{$keyword}%")
                        ->orWhere('ticket_code', 'like', "%{$keyword}%");
                });
            })
            ->when($filter['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filter['category_id'] ?? null, fn ($query, $id) => $query->where('category_id', $id))
            ->when($filter['dari'] ?? null, fn ($query, $date) => $query->whereDate('created_at', '>=', $date))
            ->when($filter['sampai'] ?? null, fn ($query, $date) => $query->whereDate('created_at', '<=', $date))
            ->orderBy('created_at')
            ->get();

        return $this->pdf('reports.rekap', [
            'complaints' => $complaints,
            'filter' => $filter,
            'categoryName' => isset($filter['category_id'])
                ? Category::find($filter['category_id'])?->name
                : null,
            'perStatus' => $complaints->countBy('status'),
            'printedBy' => $request->user()->name,
        ], 'Laporan Rekap Pengaduan', 'laporan-pengaduan.pdf', 'L');
    }

    // Tiket PDF satu pengaduan (admin atau pemilik laporan)
    public function tiket(Complaint $complaint)
    {
        Gate::authorize('view', $complaint);

        $complaint->load(['user', 'category', 'handler', 'attachments', 'statusHistories.changer']);

        return $this->pdf(
            'reports.tiket',
            compact('complaint'),
            'Tiket ' . $complaint->ticket_code,
            'tiket-' . $complaint->ticket_code . '.pdf'
        );
    }

    private function pdf(string $view, array $data, string $title, string $filename, string $orientation = 'P')
    {
        $pdf = new Html2Pdf($orientation, 'A4', 'en', true, 'UTF-8', [15, 10, 15, 10]);
        $pdf->pdf->SetTitle($title);
        $pdf->writeHTML(view($view, $data)->render());

        return response($pdf->output($filename, 'S'))
            ->header('Content-Type', 'application/pdf')
            ->header('Content-Disposition', 'inline; filename="' . $filename . '"');
    }
}