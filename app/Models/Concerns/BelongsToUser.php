<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

/**
 * Data hanya terlihat oleh pemiliknya: setiap query otomatis difilter
 * ke user yang sedang login, dan user_id otomatis terisi saat membuat data.
 * Karena route model binding juga memakai query ini, membuka data milik
 * user lain otomatis menghasilkan 404.
 */
trait BelongsToUser
{
    protected static function bootBelongsToUser(): void
    {
        static::addGlobalScope('owner', function (Builder $query) {
            if (Auth::check()) {
                $query->where($query->qualifyColumn('user_id'), Auth::id());
            }
        });

        static::creating(function ($model) {
            $model->user_id ??= Auth::id();
        });
    }
}
