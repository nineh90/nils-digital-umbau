<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $guarded = [];

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    /**
     * Die Leistungsgruppe, auf die der Kasten unter den Beiträgen dieser
     * Kategorie verlinkt. Optional – ohne sie zeigt er auf die ganze
     * Leistungsseite.
     */
    public function leistungsgruppe(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
