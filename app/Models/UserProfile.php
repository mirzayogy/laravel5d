<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProfile extends Model
{
    // Pilihan tetap untuk combobox kota
    public const KOTA = ['Banjarmasin', 'Banjarbaru', 'Martapura', 'Barabai', 'Kandangan', 'Lainnya'];

    protected $fillable = ['user_id', 'phone', 'address', 'city'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
