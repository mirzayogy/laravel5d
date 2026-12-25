<?php

namespace Tests\Feature;

use App\Models\Bird;
use App\Models\Contest;
use App\Models\Judge;
use App\Models\Organizer;
use App\Models\Species;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class MasterDataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_dashboard_shows_real_counts(): void
    {
        Species::factory()->count(3)->create();
        Organizer::factory()->count(2)->create();

        $this->get('/dashboard')
            ->assertOk()
            ->assertViewHasAll(['birds' => 0, 'contests' => 0, 'species' => 3, 'organizers' => 2]);
    }

    public function test_every_page_opens(): void
    {
        $species = Species::factory()->create(['name' => 'Murai Batu']);
        $organizer = Organizer::factory()->create(['name' => 'Kicau Mania']);

        $this->get(route('species.index'))->assertOk()->assertSee('Murai Batu');
        $this->get(route('species.create'))->assertOk();
        $this->get(route('species.edit', $species))->assertOk()->assertSee('Murai Batu');
        $this->get(route('organizers.index'))->assertOk()->assertSee('Kicau Mania');
        $this->get(route('organizers.create'))->assertOk();
        $this->get(route('organizers.edit', $organizer))->assertOk()->assertSee('Kicau Mania');
    }

    public function test_index_pages_open_without_data(): void
    {
        $this->get(route('species.index'))->assertOk()->assertSee('Belum ada data spesies.');
        $this->get(route('organizers.index'))->assertOk()->assertSee('Belum ada data penyelenggara.');
    }

    public function test_species_can_be_created_with_a_slug_from_its_name(): void
    {
        $this->post(route('species.store'), ['name' => 'Murai Batu', 'scientific_name' => 'Copsychus malabaricus'])
            ->assertRedirect(route('species.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('species', ['name' => 'Murai Batu', 'slug' => 'murai-batu', 'description' => null]);
    }

    #[DataProvider('invalidSpeciesNames')]
    public function test_species_name_is_validated(mixed $name, string $message): void
    {
        Species::factory()->create(['name' => 'Murai Batu', 'slug' => 'murai-batu']);

        $this->post(route('species.store'), ['name' => $name])->assertSessionHasErrors(['name' => $message]);

        $this->assertDatabaseCount('species', 1);
    }

    /**
     * @return array<string, array{mixed, string}>
     */
    public static function invalidSpeciesNames(): array
    {
        return [
            'empty' => ['', 'Nama spesies wajib diisi.'],
            'only punctuation' => ['!!!', 'Nama spesies harus memuat huruf atau angka.'],
            'too long' => [str_repeat('a', 101), 'Nama spesies maksimal 100 karakter.'],
            'same name' => ['Murai Batu', 'Nama spesies sudah dipakai.'],
            'same slug' => ['murai-batu', 'Nama spesies sudah dipakai.'],
        ];
    }

    public function test_species_can_be_updated_and_keep_its_own_name(): void
    {
        $species = Species::factory()->create(['name' => 'Kacer', 'slug' => 'kacer']);

        $this->put(route('species.update', $species), ['name' => 'Kacer', 'description' => 'Baru'])
            ->assertSessionHasNoErrors();
        $this->assertSame('Baru', $species->refresh()->description);

        $this->put(route('species.update', $species), ['name' => 'Kacer Poci']);
        $this->assertSame('kacer-poci', $species->refresh()->slug);
    }

    public function test_species_with_birds_cannot_be_deleted(): void
    {
        $bird = Bird::factory()->create();

        Judge::factory()->create()->species()->attach($bird->species);

        $this->get(route('species.index'))->assertDontSee('ikut terhapus');
        $this->delete(route('species.destroy', $bird->species))->assertSessionHas('error');

        $this->assertModelExists($bird->species);
    }

    public function test_deleting_a_species_warns_about_judge_certifications(): void
    {
        $species = Species::factory()->create();
        $judge = Judge::factory()->create();
        $judge->species()->attach($species);

        $this->get(route('species.index'))->assertSee('Sertifikasi 1 juri untuk spesies ini ikut terhapus.');
        $this->delete(route('species.destroy', $species))->assertSessionHas('success');

        $this->assertModelMissing($species);
        $this->assertModelExists($judge);
    }

    public function test_organizer_can_be_created_and_updated(): void
    {
        $data = ['name' => 'Kicau Mania', 'city' => 'Banjarbaru', 'phone' => '+62 812-3456-7890', 'email' => 'panitia@example.com'];

        $this->post(route('organizers.store'), $data)->assertRedirect(route('organizers.index'));
        $this->assertDatabaseHas('organizers', $data);

        $organizer = Organizer::sole();
        $this->put(route('organizers.update', $organizer), ['name' => 'Kicau Mania', 'city' => 'Martapura', 'phone' => ''])
            ->assertSessionHasNoErrors();
        $this->assertSame('Martapura', $organizer->refresh()->city);
        $this->assertNull($organizer->phone);
    }

    public function test_organizer_is_validated(): void
    {
        Organizer::factory()->create(['name' => 'Kicau Mania']);

        $this->post(route('organizers.store'), ['name' => '', 'city' => '', 'phone' => 'abc', 'email' => 'bukan-email'])
            ->assertSessionHasErrors([
                'name' => 'Nama penyelenggara wajib diisi.',
                'city' => 'Kota wajib diisi.',
                'phone' => 'Nomor telepon hanya boleh berisi angka, spasi, dan tanda + - ( ).',
                'email' => 'Format email tidak benar.',
            ]);
        $this->post(route('organizers.store'), ['name' => 'Kicau Mania', 'city' => 'Banjarbaru'])
            ->assertSessionHasErrors(['name' => 'Nama penyelenggara sudah dipakai.']);

        $this->assertDatabaseCount('organizers', 1);
    }

    public function test_organizer_can_only_be_deleted_without_contests(): void
    {
        $free = Organizer::factory()->create();
        $used = Contest::factory()->create()->organizer;

        $this->delete(route('organizers.destroy', $free))->assertSessionHas('success');
        $this->delete(route('organizers.destroy', $used))->assertSessionHas('error');

        $this->assertModelMissing($free);
        $this->assertModelExists($used);
    }
}
