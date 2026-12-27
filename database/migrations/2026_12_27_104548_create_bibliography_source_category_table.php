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
        Schema::create('bibliography_source_category', function (Blueprint $table) {
            $table->id();

            $table->foreignId('source_id')
                ->constrained('bibliographic_sources')
                ->cascadeOnDelete();

            $table->foreign('category_id')
                ->references('id')
                ->on('bibliography_categories')
                ->cascadeOnDelete();

            $table->unsignedSmallInteger('position')->default(1);

            $table->timestamps();

            $table->unique(
                ['source_id', 'category_id', 'bsc_source_category_unique']
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bibliography_source_category');
    }
};
