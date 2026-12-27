<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Override;

class BibliographyCategory extends Model{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'sort_order',
        'is_active',
    ];

    #[Override]
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean', 
        ];
    }

    public function sources(): BelongsToMany{
        return $this->belongsToMany(
            BibliographicSource::class,
            'bibliohraphy_source_category',
            'category_id',
            'source_id'
        )
            ->withPivot('position')
            ->withTimestamps();
    }
}