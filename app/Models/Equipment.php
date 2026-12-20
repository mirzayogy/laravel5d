<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipment extends Model
{
    protected $table = 'equipment';

    protected $fillable = [
        'category_id', 'name', 'description', 'stock', 'price_per_day', 'condition',
    ];

    protected function casts(): array
    {
        return ['price_per_day' => 'decimal:2'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(EquipmentImage::class);
    }

    public function packages(): BelongsToMany
    {
        return $this->belongsToMany(Package::class, 'equipment_package')
            ->withPivot('quantity');
    }

    public function rentals(): BelongsToMany
    {
        return $this->belongsToMany(Rental::class, 'equipment_rental')
            ->withPivot('quantity', 'price_per_day', 'subtotal');
    }

    public function reviewers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'reviews')
            ->withPivot('rating', 'comment', 'reviewed_at')
            ->withTimestamps();
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
