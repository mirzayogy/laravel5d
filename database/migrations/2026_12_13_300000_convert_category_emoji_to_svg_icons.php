<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const MAP = [
        '💰' => 'banknote', '💻' => 'laptop', '🎁' => 'gift', '📈' => 'trending-up', '🍔' => 'utensils',
        '🚗' => 'car', '🛒' => 'shopping-cart', '🏠' => 'home', '💡' => 'lightbulb', '📱' => 'smartphone',
        '🎓' => 'graduation-cap', '💊' => 'pill', '🎮' => 'gamepad', '✈️' => 'plane', '👕' => 'shirt', '❤️' => 'heart',
    ];

    public function up(): void
    {
        foreach (self::MAP as $emoji => $name) {
            DB::table('categories')->where('icon', $emoji)->update(['icon' => $name]);
        }
        // Emoji lain di luar daftar: tampil sebagai huruf awal nama kategori
        DB::table('categories')->whereNotIn('icon', array_values(self::MAP))->update(['icon' => null]);
    }

    public function down(): void
    {
        foreach (self::MAP as $emoji => $name) {
            DB::table('categories')->where('icon', $name)->update(['icon' => $emoji]);
        }
    }
};
