<?php

namespace Tests\Feature;

use App\Models\Bird;
use App\Models\Contest;
use App\Models\HealthRecord;
use App\Models\Judge;
use App\Models\Organizer;
use App\Models\Species;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContestDataTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_every_page_opens(): void
    {
        $bird = Bird::factory()->create(['name' => 'Petir']);
        $contest = Contest::factory()->create(['name' => 'Piala Gubernur']);

        foreach (['birds', 'judges', 'contests'] as $menu) {
            $this->get(route("$menu.index"))->assertOk();
            $this->get(route("$menu.create"))->assertOk();
        }

        $this->get(route('birds.edit', $bird))->assertOk()->assertSee('Petir');
        $this->get(route('judges.edit', $contest->chiefJudge))->assertOk()->assertSee($contest->chiefJudge->license_number);
        $this->get(route('contests.edit', $contest))->assertOk()->assertSee('Piala Gubernur');
    }

    public function test_index_pages_open_without_data(): void
    {
        $this->get(route('birds.index'))->assertOk()->assertSee('Data burung tidak ditemukan.');
        $this->get(route('judges.index'))->assertOk()->assertSee('Data juri tidak ditemukan.');
        $this->get(route('contests.index'))->assertOk()->assertSee('Data lomba tidak ditemukan.');
    }

    public function test_bird_can_be_created_and_updated(): void
    {
        $data = $this->birdData();

        $this->post(route('birds.store'), $data)->assertRedirect(route('birds.index'))->assertSessionHasNoErrors();
        $bird = Bird::sole();
        $this->assertSame('Petir', $bird->name);
        $this->assertTrue($bird->is_active);

        $this->put(route('birds.update', $bird), [...$data, 'color' => 'Hitam', 'is_active' => '0'])->assertSessionHasNoErrors();
        $this->assertSame('Hitam', $bird->refresh()->color);
        $this->assertFalse($bird->is_active);
        $this->get(route('birds.edit', $bird))->assertSeeInOrder(['id="is_active-0" value="0"', 'checked'], false);
    }

    public function test_bird_is_validated(): void
    {
        $this->post(route('birds.store'), [])->assertSessionHasErrors([
            'user_id' => 'Pemilik wajib dipilih.',
            'species_id' => 'Spesies wajib dipilih.',
            'name' => 'Nama burung wajib diisi.',
            'ring_number' => 'Nomor ring wajib diisi.',
            'sex' => 'Jenis kelamin wajib dipilih.',
            'is_active' => 'Status wajib dipilih.',
        ]);

        Bird::factory()->create(['ring_number' => 'GTG-1']);
        $this->post(route('birds.store'), $this->birdData([
            'species_id' => 999,
            'ring_number' => 'GTG-1',
            'sex' => 'other',
            'hatched_on' => now()->addDay()->toDateString(),
        ]))->assertSessionHasErrors([
            'species_id' => 'Spesies wajib dipilih.',
            'ring_number' => 'Nomor ring sudah dipakai burung lain.',
            'sex' => 'Jenis kelamin wajib dipilih.',
            'hatched_on' => 'Tanggal menetas tidak boleh setelah hari ini.',
        ]);

        $this->assertDatabaseCount('birds', 1);
    }

    public function test_bird_in_a_contest_cannot_be_deleted(): void
    {
        $free = Bird::factory()->create();
        HealthRecord::factory()->for($free)->create();
        $entered = Bird::factory()->create();
        $entered->contests()->attach(Contest::factory()->create(), ['entry_number' => 1, 'division' => 'novice']);

        $this->get(route('birds.index'))->assertSee('1 catatan kesehatan dan 0 catatan latihan ikut terhapus.');
        $this->delete(route('birds.destroy', $free))->assertSessionHas('success');
        $this->delete(route('birds.destroy', $entered))->assertSessionHas('error');

        $this->assertModelMissing($free);
        $this->assertDatabaseCount('bird_contest', 1);
    }

    public function test_birds_can_be_searched_and_filtered(): void
    {
        $kacer = Species::factory()->create(['name' => 'Kacer']);
        Bird::factory()->create(['name' => 'Petir', 'ring_number' => 'AAA-1', 'species_id' => $kacer]);
        Bird::factory()->create(['name' => 'Badai', 'ring_number' => 'BBB-2']);

        $names = fn (array $query) => $this->get(route('birds.index', $query))->assertOk()->viewData('birds')->pluck('name')->all();

        $this->assertSame(['Badai', 'Petir'], $names([]));
        $this->assertSame(['Petir'], $names(['q' => 'peti']));
        $this->assertSame(['Badai'], $names(['q' => 'BBB']));
        $this->assertSame(['Petir'], $names(['species_id' => $kacer->id]));
        $this->assertSame([], $names(['q' => 'Badai', 'species_id' => $kacer->id]));
        $this->get(route('birds.index', ['q' => ['bukan teks']]))->assertNotFound();
    }

    public function test_pagination_keeps_the_search(): void
    {
        $owner = User::factory()->create();
        $species = Species::factory()->create();
        Bird::factory()->count(12)->for($owner, 'owner')->for($species)->create(['name' => 'Petir']);

        $this->get(route('birds.index', ['q' => 'Petir']))
            ->assertSee('Menampilkan')
            ->assertSee('q=Petir&amp;page=2', false);
        $this->assertCount(2, $this->get(route('birds.index', ['q' => 'Petir', 'page' => 2]))->viewData('birds'));
    }

    public function test_judge_is_saved_with_certified_species(): void
    {
        [$kacer, $kenari] = Species::factory()->count(2)->create();
        $data = ['name' => 'Budi', 'license_number' => 'JDG-1', 'city' => '', 'years_of_experience' => 5];

        $this->post(route('judges.store'), [...$data, 'species' => [$kacer->id, $kenari->id]])->assertSessionHasNoErrors();
        $judge = Judge::sole();
        $this->assertCount(2, $judge->species);

        $this->put(route('judges.update', $judge), [...$data, 'species' => [$kenari->id]])->assertSessionHasNoErrors();
        $this->assertSame([$kenari->id], $judge->refresh()->species->modelKeys());

        $this->put(route('judges.update', $judge), $data)->assertSessionHasNoErrors();
        $this->assertCount(0, $judge->refresh()->species);
    }

    public function test_judge_is_validated(): void
    {
        Judge::factory()->create(['license_number' => 'JDG-1']);

        $this->post(route('judges.store'), ['license_number' => 'JDG-1', 'years_of_experience' => -1, 'species' => [999]])
            ->assertSessionHasErrors([
                'name' => 'Nama juri wajib diisi.',
                'license_number' => 'Nomor lisensi sudah dipakai juri lain.',
                'years_of_experience' => 'Pengalaman harus berupa angka 0 sampai 80 tahun.',
                'species.0' => 'Pilihan spesies tidak benar.',
            ]);

        $this->assertDatabaseCount('judges', 1);
    }

    public function test_chief_judge_cannot_be_deleted(): void
    {
        $free = Judge::factory()->create();
        $chief = Contest::factory()->create()->chiefJudge;

        $this->delete(route('judges.destroy', $free))->assertSessionHas('success');
        $this->delete(route('judges.destroy', $chief))->assertSessionHas('error');

        $this->assertModelMissing($free);
        $this->assertModelExists($chief);
    }

    public function test_contest_can_be_created_and_updated(): void
    {
        $data = $this->contestData();

        $this->post(route('contests.store'), $data)->assertRedirect(route('contests.index'))->assertSessionHasNoErrors();
        $contest = Contest::sole();
        $this->assertNull($contest->chief_judge_id);
        $this->get(route('contests.index'))->assertSee('Rp 75.000')->assertSee('01-02-2027');

        $this->put(route('contests.update', $contest), [...$data, 'status' => 'finished'])->assertSessionHasNoErrors();
        $this->assertSame('finished', $contest->refresh()->status);
    }

    public function test_contest_is_validated(): void
    {
        $this->post(route('contests.store'), $this->contestData([
            'organizer_id' => '', 'name' => '', 'held_on' => 'besok', 'registration_fee' => '75.000,-', 'status' => 'batal',
        ]))->assertSessionHasErrors([
            'organizer_id' => 'Penyelenggara wajib dipilih.',
            'name' => 'Nama lomba wajib diisi.',
            'held_on' => 'Tanggal lomba wajib diisi dengan benar.',
            'registration_fee' => 'Biaya pendaftaran harus berupa angka 0 sampai 100.000.000, tanpa titik.',
            'status' => 'Status wajib dipilih.',
        ]);

        $this->assertDatabaseCount('contests', 0);
    }

    public function test_contests_can_be_filtered_by_status(): void
    {
        Contest::factory()->upcoming()->create(['name' => 'Baru']);
        Contest::factory()->finished()->create(['name' => 'Lama']);

        $names = fn (string $status) => $this->get(route('contests.index', ['status' => $status]))->viewData('contests')->pluck('name')->all();

        $this->assertSame(['Lama'], $names('finished'));
        $this->assertSame(['Baru', 'Lama'], $names('tidak-ada'));
    }

    public function test_contest_with_entries_cannot_be_deleted(): void
    {
        [$free, $used] = Contest::factory()->count(2)->create();
        $used->birds()->attach(Bird::factory()->create(), ['entry_number' => 1, 'division' => 'novice']);

        $this->delete(route('contests.destroy', $free))->assertSessionHas('success');
        $this->delete(route('contests.destroy', $used))->assertSessionHas('error');

        $this->assertModelMissing($free);
        $this->assertDatabaseCount('bird_contest', 1);
    }

    private function birdData(array $changes = []): array
    {
        return [
            'user_id' => User::factory()->create()->id,
            'species_id' => Species::factory()->create()->id,
            'name' => 'Petir',
            'ring_number' => 'GTG-0001',
            'sex' => 'male',
            'hatched_on' => '2025-01-31',
            'color' => '',
            'is_active' => '1',
            ...$changes,
        ];
    }

    private function contestData(array $changes = []): array
    {
        return [
            'organizer_id' => Organizer::factory()->create()->id,
            'chief_judge_id' => '',
            'name' => 'Piala Gubernur',
            'venue' => 'Lapangan Murjani',
            'city' => 'Banjarbaru',
            'held_on' => '2027-02-01',
            'registration_fee' => '75000',
            'status' => 'upcoming',
            ...$changes,
        ];
    }
}
