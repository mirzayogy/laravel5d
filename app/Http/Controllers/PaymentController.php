<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Support\Access;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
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
}
