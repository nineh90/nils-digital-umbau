<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceCategory extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['page_active' => 'boolean'];
    }

    /** Referenzen auf der eigenen Seite der Gruppe (NID-86). */
    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class)->withPivot('position')->orderByPivot('position');
    }

    /** Hat die Gruppe eine eigene Seite unter /leistungen/{slug}? */
    public function hatSeite(): bool
    {
        return $this->page_active && filled($this->page_content);
    }

    /** Wohin ein Verweis auf diese Gruppe zeigt: eigene Seite oder Abschnitt der Preisliste. */
    public function adresse(): string
    {
        return $this->hatSeite()
            ? route('leistungen.gruppe', $this->slug)
            : route('leistungen').'#gruppe-'.$this->slug;
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class)->orderBy('position');
    }
}
