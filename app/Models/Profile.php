<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Profile extends Model
{
    protected $fillable = ['user_id', 'nik', 'phone', 'address', 'id_card_photo'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
