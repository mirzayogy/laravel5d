<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RentalReturn extends Model
{
    protected $table = 'returns';

    protected $fillable = [
        'rental_id', 'returned_at', 'late_days', 'late_fee', 'condition_notes',
    ];

    protected function casts(): array
    {
        return [
            'returned_at' => 'date',
            'late_fee' => 'decimal:2',
        ];
    }

    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class);
    }
}
