<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bibliography_source_category', function (Blueprint $table) {
            $table->id();

            // Hubungan ke tabel sumber bibliografi.
            $table->foreignId('source_id')
                ->constrained('bibliographic_sources')
                ->cascadeOnDelete();

            // Hubungan ke tabel kategori.
            $table->foreignId('category_id')
                ->constrained('bibliography_categories')
                ->cascadeOnDelete();

            // Urutan kategori pada suatu sumber.
            $table->unsignedSmallInteger('position')->default(1);

            $table->timestamps();

            // Satu sumber tidak boleh memiliki kategori yang sama dua kali.
            $table->unique(
                ['source_id', 'category_id'],
                'bsc_source_category_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bibliography_source_category');
    }
};