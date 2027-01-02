<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $table = 'booking';

    protected $guarded = [];

    public const STATUS = ['pending', 'disetujui', 'ditolak', 'batal'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_masuk_rencana' => 'date',
            'dp' => 'decimal:2',
        ];
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class);
    }

    public function calonPenghuni(): BelongsTo
    {
        return $this->belongsTo(User::class, 'calon_penghuni_id');
    }
}
