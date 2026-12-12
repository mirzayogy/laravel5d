<?php

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use BelongsToUser;

    protected $fillable = ['user_id', 'name', 'type', 'icon'];

    // Kategori awal yang dibuat untuk setiap user baru
    public const DEFAULTS = [
        ['name' => 'Gaji', 'type' => 'income', 'icon' => '💰'],
        ['name' => 'Freelance', 'type' => 'income', 'icon' => '💻'],
        ['name' => 'Makan & Minum', 'type' => 'expense', 'icon' => '🍔'],
        ['name' => 'Transportasi', 'type' => 'expense', 'icon' => '🚗'],
    ];
}
