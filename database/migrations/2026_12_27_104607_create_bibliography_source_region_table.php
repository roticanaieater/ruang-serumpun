<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bibliography_source_region', function (Blueprint $table) {
            $table->id();

            // Hubungan ke sumber bibliografi.
            $table->foreignId('source_id')
                ->constrained('bibliographic_sources')
                ->cascadeOnDelete();

            // Hubungan ke wilayah.
            $table->foreignId('region_id')
                ->constrained('regions')
                ->cascadeOnDelete();

            $table->unsignedSmallInteger('position')->default(1);

            $table->timestamps();

            // Satu sumber tidak boleh dihubungkan ke wilayah yang sama dua kali.
            $table->unique(
                ['source_id', 'region_id'],
                'bsc_source_region_unique'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bibliography_source_region');
    }
};
