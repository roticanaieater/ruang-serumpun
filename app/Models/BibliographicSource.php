<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BibliographicSource extends Model
{
    protected $fillable = [
        'reference_code',
        'source_type',
        'sort_key',
        'title',
        'subtitle',
        'container_title',
        'edition',
        'publisher',
        'publication_place',
        'publication_year',
        'volume',
        'issue',
        'page_range',
        'doi',
        'url',
        'archive_code',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'publication_year' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    // Semua kontributor yang terhubung ke sumber.
    public function contributors(): BelongsToMany
    {
        return $this->belongsToMany(
            BibliographicContributor::class,
            'bibliography_source_contributor',
            'source_id',
            'contributor_id'
        )
            ->withPivot(['role', 'position'])
            ->withTimestamps()
            ->orderByPivot('position');
    }

    // Penulis.
    public function authors(): BelongsToMany
    {
        return $this->contributors()->wherePivot('role', 'author');
    }

    // Editor.
    public function editors(): BelongsToMany
    {
        return $this->contributors()->wherePivot('role', 'editor');
    }

    // Penerjemah.
    public function translators(): BelongsToMany
    {
        return $this->contributors()->wherePivot('role', 'translator');
    }

    // Kategori bibliografi.
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(
            BibliographyCategory::class,
            'bibliography_source_category',
            'source_id',
            'category_id'
        )
            ->withPivot('position')
            ->withTimestamps()
            ->orderByPivot('position');
    }

    // Wilayah terkait.
    public function regions(): BelongsToMany
    {
        return $this->belongsToMany(
            Region::class,
            'bibliography_source_region',
            'source_id',
            'region_id'
        )
            ->withPivot('position')
            ->withTimestamps()
            ->orderByPivot('position');
    }

    // Query khusus sumber yang sudah dipublikasikan.
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }
}