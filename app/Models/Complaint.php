<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Complaint extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'category_id',
        'ticket_code',
        'title',
        'description',
        'location',
        'incident_date',
        'status',
        'is_anonymous',
        'handled_by',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'incident_date' => 'date',
            'is_anonymous' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }

    // Admin melihat semua pengaduan, user hanya miliknya sendiri
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $user->isAdmin() ? $query : $query->where('user_id', $user->id);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function handler()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function attachments()
    {
        return $this->hasMany(ComplaintAttachment::class);
    }

    public function responses()
    {
        return $this->hasMany(ComplaintResponse::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(ComplaintStatusHistory::class);
    }
}