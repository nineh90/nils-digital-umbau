<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Ein Standort mit eigener Seite unter /webdesign-{slug} (NID-87).
 */
class Location extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function projects(): BelongsToMany
    {
        // Ohne orderByPivot: Filament fragt die Auswahl mit distinct ab, und
        // PostgreSQL kann projects.tags (json) nicht vergleichen. Sortiert
        // wird dort, wo die Seite die Projekte lädt.
        return $this->belongsToMany(Project::class)->withPivot('position');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('position');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
