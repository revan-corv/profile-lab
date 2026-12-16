<?php

namespace App\Models\Concerns;

use App\Models\Laboratorium;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToLaboratorium
{
    public function laboratorium(): BelongsTo
    {
        return $this->belongsTo(Laboratorium::class, 'laboratorium_id');
    }

    public function scopeForLab(Builder $query, ?Laboratorium $lab): Builder
    {
        if (!$lab) {
            return $query;
        }

        return $query->where('laboratorium_id', $lab->id);
    }
}
