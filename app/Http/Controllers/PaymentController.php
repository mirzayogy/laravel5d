<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\User;
use App\Services\BookingService;
use App\Support\Access;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    public function __construct(private BookingService $service)
    {
    }

    public function index(Request $request)
    {
        $payments = Payment::visibleTo($request->user())
            ->with(['booking.tenant', 'booking.room'])
            ->when($request->status, fn ($query, $status) => $query->where('status', $status))
            ->when($request->type, fn ($query, $type) => $query->where('type', $type))
            ->orderByDesc('due_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('payments.index', compact('payments'));
    }

    public function show(Payment $payment)
    {
        abort_unless(Access::payment($payment), 404);

        $payment->load(['booking.tenant', 'booking.room.property', 'verifier']);

        return view('payments.show', compact('payment'));
    }

    /** Penghuni (atau pemilik) mengunggah bukti bayar transfer/QRIS. */
    public function proof(Request $request, Payment $payment)
    {
        abort_unless(Access::payment($payment), 403);

        $data = $request->validate([
            'method' => ['required', Rule::in(['transfer', 'qris'])],
            'proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ]);

        $path = $request->file('proof')->store('proofs', 'public');

        try {
            $this->service->submitProof($payment, $data['method'], $path);
        } catch (ValidationException $e) {
            Storage::disk('public')->delete($path);
            throw $e;
        }

        return back()->with('success', 'Bukti bayar terkirim. Menunggu verifikasi pemilik.');
    }

    public function verify(Request $request, Payment $payment)
    {
        abort_unless(Access::managePayment($payment), 403);

        $this->service->verify($payment, $this->actor($request));

        return back()->with('success', 'Pembayaran diverifikasi dan dinyatakan lunas.');
    }

    public function reject(Request $request, Payment $payment)
    {
        abort_unless(Access::managePayment($payment), 403);

        $data = $request->validate(['notes' => ['nullable', 'string', 'max:255']]);

        $this->service->reject($payment, $data['notes'] ?? null);

        return back()->with('success', 'Bukti bayar ditolak.');
    }

    /** Pemilik mencatat pembayaran langsung (tunai, atau transfer yang diterima di tempat). */
    public function pay(Request $request, Payment $payment)
    {
        abort_unless(Access::managePayment($payment), 403);

        $data = $request->validate(['method' => ['required', Rule::in(['cash', 'transfer', 'qris'])]]);

        $this->service->markPaid($payment, $this->actor($request), $data['method']);

        return back()->with('success', 'Pembayaran dicatat lunas.');
    }

    /** Sebelum login dipasang (P05), pengguna anonim dicatat sebagai admin pertama. */
    private function actor(Request $request): User
    {
        return $request->user() ?? User::where('role', 'admin')->firstOrFail();
    }
}
