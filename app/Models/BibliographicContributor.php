<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BibliographicContributor extends Model{
    protected $fillable = [
        'contributor_type',
        'given_name',
        'family_name',
        'display_name',
        'sort_name',
    ];

    public function sources(): BelongsToMany{
        return $this->belongsToMany(
            BibliographicSource::class,
            'bibliography_source_contributor',
            'contributor_id',
            'source_id'
        )
            ->withPivot(['role', 'position'])
            ->withTimestamps();
    }
}