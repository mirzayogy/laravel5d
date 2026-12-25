<?php

namespace Tests\Feature;

use App\Models\Bird;
use App\Models\Contest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContestEntryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_contest_page_opens_in_every_status(): void
    {
        foreach (['upcoming' => 'Daftarkan Burung', 'ongoing' => 'Simpan Nilai', 'finished' => 'Cetak Hasil'] as $status => $text) {
            $contest = $this->contestWithBirds($status, 1);

            $this->get(route('contests.show', $contest))->assertOk()->assertSee($text)->assertSee($contest->birds->first()->ring_number);
        }

        $this->get(route('contests.show', Contest::factory()->create()))->assertOk()->assertSee('Belum ada peserta.');
    }

    public function test_birds_get_the_next_entry_number(): void
    {
        $contest = Contest::factory()->upcoming()->create();
        [$first, $second] = Bird::factory()->count(2)->create();

        foreach ([$first, $second] as $bird) {
            $this->post(route('contests.entries.store', $contest), ['bird_id' => $bird->id, 'division' => 'novice'])
                ->assertSessionHasNoErrors()
                ->assertSessionHas('success');
        }

        $this->assertSame([1, 2], $contest->birds->pluck('entry.entry_number')->all());
        $this->assertNotNull($contest->birds->first()->entry->registered_at);
    }

    public function test_registration_is_validated(): void
    {
        $contest = $this->contestWithBirds('upcoming', 1);
        $url = route('contests.entries.store', $contest);

        $this->post($url, ['bird_id' => '', 'division' => 'raja'])
            ->assertSessionHasErrors(['bird_id' => 'Burung wajib dipilih dari burung yang aktif.', 'division' => 'Kelas wajib dipilih.']);
        $this->post($url, ['bird_id' => $contest->birds->first()->id, 'division' => 'novice'])
            ->assertSessionHasErrors(['bird_id' => 'Burung ini sudah terdaftar di lomba ini.']);

        $inactive = Bird::factory()->create(['is_active' => false]);
        $this->post($url, ['bird_id' => $inactive->id, 'division' => 'novice'])->assertSessionHasErrors('bird_id');
        $this->get(route('contests.show', $contest))->assertDontSee($inactive->ring_number);

        $this->assertDatabaseCount('bird_contest', 1);
    }

    public function test_registration_is_closed_after_the_contest_starts(): void
    {
        $bird = Bird::factory()->create();

        foreach (['ongoing', 'finished'] as $status) {
            $contest = $this->contestWithBirds($status, 1);

            $this->post(route('contests.entries.store', $contest), ['bird_id' => $bird->id, 'division' => 'novice'])->assertSessionHas('error');
            $this->delete(route('contests.entries.destroy', [$contest, $contest->birds->first()]))->assertSessionHas('error');

            $this->assertSame(1, $contest->entries()->count());
        }
    }

    public function test_an_entry_can_be_cancelled_before_the_contest(): void
    {
        $contest = $this->contestWithBirds('upcoming', 2);
        $other = $this->contestWithBirds('upcoming', 1);

        $this->delete(route('contests.entries.destroy', [$contest, $other->birds->first()]))->assertNotFound();
        $this->delete(route('contests.entries.destroy', [$contest, $contest->birds->first()]))->assertSessionHas('success');

        $this->assertSame(1, $contest->entries()->count());
        $this->assertDatabaseCount('birds', 3);
    }

    public function test_scores_give_ranks_and_equal_scores_share_a_rank(): void
    {
        $contest = $this->contestWithBirds('ongoing', 5);
        $other = $this->contestWithBirds('ongoing', 1);
        $ids = $contest->birds->modelKeys();
        $scores = array_combine($ids, ['85.5', '90', '9.75', '90.00', '']);

        $this->put(route('contests.entries.update', $contest), ['scores' => $scores + [$other->birds->first()->id => '99']])
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $ranks = fn () => $contest->entries()->orderBy('entry_number')->pluck('final_rank')->all();
        $this->assertSame([3, 1, 4, 1, null], $ranks());
        $this->assertNull($other->entries()->sole()->total_score);

        // Clearing a score also clears its rank and moves the others up.
        $this->put(route('contests.entries.update', $contest), ['scores' => [$ids[1] => '']]);
        $this->assertSame([2, null, 3, 1, null], $ranks());
    }

    public function test_scores_are_validated(): void
    {
        $contest = $this->contestWithBirds('ongoing', 3);
        [$a, $b, $c] = $contest->birds->modelKeys();

        $this->put(route('contests.entries.update', $contest), ['scores' => [$a => '100.01', $b => 'bagus', $c => '80.123']])
            ->assertSessionHasErrors(["scores.$a", "scores.$b", "scores.$c"]);

        $this->assertSame(0, $contest->entries()->whereNotNull('total_score')->count());
    }

    public function test_scores_can_only_be_saved_during_the_contest(): void
    {
        foreach (['upcoming', 'finished'] as $status) {
            $contest = $this->contestWithBirds($status, 1);

            $this->put(route('contests.entries.update', $contest), ['scores' => [$contest->birds->first()->id => '80']])->assertSessionHas('error');

            $this->assertNull($contest->entries()->sole()->total_score);
        }
    }

    public function test_results_are_printed_for_finished_contests_only(): void
    {
        $response = $this->get(route('contests.report', $this->contestWithBirds('finished', 2)))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());

        $this->get(route('contests.report', $this->contestWithBirds('ongoing', 1)))->assertNotFound();
    }

    private function contestWithBirds(string $status, int $count): Contest
    {
        $contest = Contest::factory()->{$status}()->create();

        foreach (Bird::factory()->count($count)->create() as $index => $bird) {
            $contest->birds()->attach($bird, ['entry_number' => $index + 1, 'division' => 'novice']);
        }

        return $contest->load('birds');
    }
}
