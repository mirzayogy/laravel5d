<?php

namespace App\Models;

use Database\Factories\ContestFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

#[Fillable([
    'organizer_id',
    'chief_judge_id',
    'name',
    'venue',
    'city',
    'held_on',
    'registration_fee',
    'status',
])]
class Contest extends Model
{
    /** @use HasFactory<ContestFactory> */
    use HasFactory;

    /** Values of the status column with their labels. */
    public const STATUSES = ['upcoming' => 'Akan datang', 'ongoing' => 'Berlangsung', 'finished' => 'Selesai'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'held_on' => 'date',
            'registration_fee' => 'integer',
        ];
    }

    /**
     * Inverse one-to-many: the organizer who holds this contest.
     */
    public function organizer(): BelongsTo
    {
        return $this->belongsTo(Organizer::class);
    }

    /**
     * Inverse one-to-many: the chief judge of this contest.
     */
    public function chiefJudge(): BelongsTo
    {
        return $this->belongsTo(Judge::class, 'chief_judge_id');
    }

    /**
     * Many-to-many with pivot data: the birds entered in this contest.
     * The pivot is exposed as $bird->entry.
     */
    public function birds(): BelongsToMany
    {
        return $this->belongsToMany(Bird::class, 'bird_contest')
            ->using(ContestEntry::class)
            ->as('entry')
            ->withPivot(ContestEntry::PIVOT_COLUMNS);
    }

    /**
     * One-to-many: the rows of the pivot table, one per entered bird.
     */
    public function entries(): HasMany
    {
        return $this->hasMany(ContestEntry::class);
    }

    /**
     * Save scores and work out the ranks of the whole contest again.
     * Equal scores share a rank and the next rank is skipped (1, 1, 3). No score means no rank.
     *
     * @param  array<int, float|string|null>  $scores  Scores by bird id. Birds that are not in this contest are ignored.
     */
    public function recordScores(array $scores): void
    {
        DB::transaction(function () use ($scores) {
            foreach ($scores as $birdId => $score) {
                $this->entries()->where('bird_id', $birdId)->update(['total_score' => $score, 'final_rank' => null]);
            }

            $saved = $this->entries()->whereNotNull('total_score')->pluck('total_score', 'bird_id');

            foreach ($saved as $birdId => $score) {
                $this->entries()->where('bird_id', $birdId)->update([
                    'final_rank' => 1 + $saved->filter(fn ($other) => (float) $other > (float) $score)->count(),
                ]);
            }
        });
    }
}
