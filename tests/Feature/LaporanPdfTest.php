<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LaporanPdfTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{string}>
     */
    public static function laporan(): array
    {
        return ['kamar' => ['/laporan/kamar'], 'penghuni' => ['/laporan/penghuni']];
    }

    #[DataProvider('laporan')]
    public function test_laporan_menghasilkan_pdf(string $url): void
    {
        $this->seed(DatabaseSeeder::class);

        $respons = $this->actingAs(User::where('role', 'pemilik')->first())->get($url)->assertOk()->assertHeader('Content-Type', 'application/pdf');

        $this->assertStringStartsWith('%PDF-', $respons->getContent());
    }
}
