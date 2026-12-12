<?php

namespace App\Models;

use App\Models\Concerns\BelongsToUser;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use BelongsToUser;

    protected $fillable = ['user_id', 'name', 'type', 'icon', 'monthly_budget'];

    protected $casts = ['monthly_budget' => 'decimal:2'];

    /** Mulai "hampir habis" saat pemakaian mencapai persentase ini */
    public const BUDGET_WARN_PCT = 80;

    // Kategori awal yang dibuat untuk setiap user baru
    public const DEFAULTS = [
        ['name' => 'Gaji', 'type' => 'income', 'icon' => '💰'],
        ['name' => 'Freelance', 'type' => 'income', 'icon' => '💻'],
        ['name' => 'Makan & Minum', 'type' => 'expense', 'icon' => '🍔'],
        ['name' => 'Transportasi', 'type' => 'expense', 'icon' => '🚗'],
    ];

    // Pilihan ikon di form kategori
    public const ICONS = ['💰', '💻', '🎁', '📈', '🍔', '🚗', '🛒', '🏠', '💡', '📱', '🎓', '💊', '🎮', '✈️', '👕', '❤️'];

    /**
     * Status anggaran untuk total pengeluaran tertentu.
     * Mengembalikan null jika kategori tidak punya anggaran.
     */
    public function budgetStatus(float $spent): ?array
    {
        $limit = (float) $this->monthly_budget;
        if ($limit <= 0) {
            return null;
        }

        $pct = $spent / $limit * 100;

        return [
            'spent' => $spent,
            'limit' => $limit,
            'left'  => $limit - $spent,
            'pct'   => (int) round($pct),
            'state' => $pct > 100 ? 'over' : ($pct >= self::BUDGET_WARN_PCT ? 'warn' : 'ok'),
        ];
    }

    /** Kategori sistem untuk selisih saldo saat saldo akun diubah manual; dibuat saat pertama dibutuhkan */
    public static function adjustment(string $type): self
    {
        return static::firstOrCreate(['name' => 'Penyesuaian Saldo', 'type' => $type]);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }
}
