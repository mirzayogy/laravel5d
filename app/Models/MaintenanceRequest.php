<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class MaintenanceRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id', 'tenant_id', 'title', 'description', 'priority', 'status', 'resolved_at',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class)->withTrashed();
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    /** Polymorphic One-to-Many: foto kerusakan. */
    public function images(): MorphMany
    {
        return $this->morphMany(Image::class, 'imageable')->orderBy('sort_order');
    }

    public function scopeVisibleTo(Builder $query, ?User $user): Builder
    {
        if (! $user || $user->isAdmin()) {
            return $query;
        }

        if ($user->isOwner()) {
            return $query->whereHas('room', function ($room) use ($user) {
                $room->withTrashed()->whereHas('property', function ($property) use ($user) {
                    $property->withTrashed()->where('owner_id', $user->id);
                });
            });
        }

        return $query->where('tenant_id', $user->id);
    }
}
