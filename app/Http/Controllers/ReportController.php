<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Property;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Spipu\Html2Pdf\Html2Pdf;

/** Laporan PDF (spipu/html2pdf) untuk admin dan pemilik. */
class ReportController extends Controller
{
    public function index(Request $request)
    {
        return view('reports.index', [
            'properties' => Property::visibleTo($request->user())->orderBy('name')->get(),
            'month' => now()->format('Y-m'),
        ]);
    }

    public function bookings(Request $request)
    {
        [$start, $end, $property] = $this->filters($request);

        $rows = Booking::visibleTo($request->user())
            ->with(['tenant', 'room.property'])
            ->whereDate('start_date', '>=', $start)->whereDate('start_date', '<=', $end)
            ->when($property, fn ($q) => $q->whereHas('room', fn ($r) => $r->where('property_id', $property->id)))
            ->orderBy('start_date')->get();

        return $this->pdf('reports.pdf.bookings', 'laporan-booking', compact('rows', 'start', 'end', 'property'));
    }

    public function payments(Request $request)
    {
        [$start, $end, $property] = $this->filters($request);

        $rows = Payment::visibleTo($request->user())
            ->with(['booking.tenant', 'booking.room.property'])
            ->whereDate('due_date', '>=', $start)->whereDate('due_date', '<=', $end)
            ->when($property, fn ($q) => $q->whereHas('booking.room', fn ($r) => $r->where('property_id', $property->id)))
            ->orderBy('due_date')->get();

        return $this->pdf('reports.pdf.payments', 'laporan-pembayaran', compact('rows', 'start', 'end', 'property'));
    }

    /** Ringkasan pendapatan: sewa + denda lunas, dikelompokkan per kos. Deposit dan pengembalian tidak dihitung. */
    public function summary(Request $request)
    {
        [$start, $end, $property] = $this->filters($request);

        $paid = Payment::visibleTo($request->user())
            ->with('booking.room.property')
            ->where('status', 'paid')
            ->whereDate('paid_at', '>=', $start)->whereDate('paid_at', '<=', $end)
            ->when($property, fn ($q) => $q->whereHas('booking.room', fn ($r) => $r->where('property_id', $property->id)))
            ->get();

        $perProperty = $paid->groupBy(fn ($p) => $p->booking->room->property->name)->map(fn ($group) => [
            'rent' => (float) $group->where('type', 'rent')->sum('amount'),
            'late_fee' => (float) $group->where('type', 'late_fee')->sum('amount'),
            'deposit' => (float) $group->where('type', 'deposit')->sum('amount'),
            'refund' => (float) $group->where('type', 'refund')->sum('amount'),
        ])->sortKeys();

        return $this->pdf('reports.pdf.summary', 'ringkasan-pendapatan', compact('perProperty', 'start', 'end', 'property'));
    }

    private function filters(Request $request): array
    {
        $request->validate([
            'month' => ['required', 'date_format:Y-m'],
            'property_id' => ['nullable', 'integer'],
        ]);

        $start = Carbon::createFromFormat('Y-m', $request->month)->startOfMonth();
        $end = $start->copy()->endOfMonth();

        $property = $request->filled('property_id')
            ? Property::visibleTo($request->user())->findOrFail($request->property_id)
            : null;

        return [$start, $end, $property];
    }

    private function pdf(string $view, string $name, array $data)
    {
        $html = view($view, $data)->render();

        $pdf = new Html2Pdf('P', 'A4', 'en', true, 'UTF-8', [10, 10, 10, 10]);
        $pdf->writeHTML($html);

        return response($pdf->output($name.'.pdf', 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="'.$name.'-'.$data['start']->format('Y-m').'.pdf"',
        ]);
    }
}
