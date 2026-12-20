<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    // Pilihan tetap untuk radiobutton metode pembayaran
    public const METHOD = ['transfer' => 'Transfer', 'tunai' => 'Tunai'];

    protected $fillable = [
        'order_id', 'method', 'amount', 'proof_path', 'status', 'note', 'paid_at', 'verified_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function proofUrl(): ?string
    {
        return $this->proof_path ? asset('storage/' . $this->proof_path) : null;
    }
}
