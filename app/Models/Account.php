<?php

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Account extends Model
{
    use BelongsToUser;

    // Mengizinkan 4 kolom ini diisi form
    protected $fillable = ['user_id', 'name', 'balance', 'type'];

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
