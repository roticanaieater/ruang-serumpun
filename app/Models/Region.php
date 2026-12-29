<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Region extends Model
{
    protected $fillable = [
        'parent_id',
        'name',
        'slug',
        'region_type',
        'region_group',
        'country_code',
        'iso_code',
        'flag_path',
        'short_code',
        'subtitle',
        'sort_order',
        'is_selectable',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_selectable' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    // wilayah induk
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Region::class, 'parent_id');
    }

    // wilayah turunan
    public function children(): HasMany
    {
        return $this->hasMany(Region::class, 'parent_id')
            ->orderBy('sort_order')
            ->orderBy('name');
    }

    // sumber pustaka yang terkait
    public function sources(): BelongsToMany
    {
        return $this->belongsToMany(
            BibliographicSource::class,
            'bibliography_source_region',
            'region_id',
            'source_id'
        )
            ->withPivot('position')
            ->withTimestamps();
    }
}
