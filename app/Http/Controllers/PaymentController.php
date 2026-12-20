<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function store(Request $request, Order $pesanan)
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $pesanan->user_id === $user->id, 403);

        if ($pesanan->status !== 'pending') {
            return back()->with('error', 'Pembayaran hanya bisa dicatat untuk pesanan berstatus Pending.');
        }

        // Pelanggan hanya boleh membayar dengan transfer, pembayaran tunai dicatat admin
        $metode = $user->isAdmin() ? array_keys(Payment::METHOD) : ['transfer'];

        $data = $request->validate([
            'method' => ['required', Rule::in($metode)],
            'amount' => ['required', 'integer', 'min:1'],
            'proof' => ['nullable', 'required_if:method,transfer', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'note' => ['nullable', 'string', 'max:255'],
        ], [
            'method.required' => 'Metode pembayaran wajib dipilih.',
            'amount.required' => 'Jumlah pembayaran wajib diisi.',
            'amount.integer' => 'Jumlah pembayaran harus berupa angka bulat.',
            'amount.min' => 'Jumlah pembayaran minimal 1.',
            'proof.required_if' => 'Bukti transfer wajib diunggah untuk pembayaran transfer.',
            'proof.image' => 'Bukti transfer harus berupa gambar.',
            'proof.mimes' => 'Format bukti harus jpg, jpeg, png, atau webp.',
            'proof.max' => 'Ukuran bukti maksimal 2 MB.',
        ]);

        $tunai = $data['method'] === 'tunai';

        $pesanan->payments()->create([
            'method' => $data['method'],
            'amount' => $data['amount'],
            'proof_path' => $request->hasFile('proof') ? $request->file('proof')->store('payments', 'public') : null,
            // Pembayaran tunai langsung terverifikasi, transfer menunggu verifikasi
            'status' => $tunai ? 'verified' : 'pending',
            'note' => $data['note'] ?? null,
            'paid_at' => now(),
            'verified_at' => $tunai ? now() : null,
        ]);

        if ($tunai) {
            $this->sinkronkanStatus($pesanan);
        }

        return back()->with('success', $tunai ? 'Pembayaran tunai dicatat.' : 'Bukti transfer diunggah dan menunggu verifikasi.');
    }

    public function verify(Payment $pembayaran)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        if ($pembayaran->status !== 'pending') {
            return back()->with('error', 'Hanya pembayaran berstatus Pending yang bisa diverifikasi.');
        }

        $pembayaran->update(['status' => 'verified', 'verified_at' => now()]);
        $this->sinkronkanStatus($pembayaran->order);

        return back()->with('success', 'Pembayaran diverifikasi.');
    }

    public function reject(Payment $pembayaran)
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        if ($pembayaran->status !== 'pending') {
            return back()->with('error', 'Hanya pembayaran berstatus Pending yang bisa ditolak.');
        }

        $pembayaran->update(['status' => 'rejected', 'verified_at' => now()]);

        return back()->with('success', 'Pembayaran ditolak.');
    }

    // Pesanan menjadi Paid jika total pembayaran terverifikasi sudah mencukupi
    private function sinkronkanStatus(Order $order): void
    {
        $terbayar = $order->payments()->where('status', 'verified')->sum('amount');

        if ($order->status === 'pending' && $terbayar >= $order->total_amount) {
            $order->update(['status' => 'paid']);
        }
    }
}
