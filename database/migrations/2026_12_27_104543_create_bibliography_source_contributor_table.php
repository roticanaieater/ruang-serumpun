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
        Schema::create('bibliography_source_contributor', function (Blueprint $table) {
            $table->id();

            $table->foreignId('source_id')
                ->constrained('bibliographic_sources')
                ->cascadeOnDelete();

            $table->foreignId('contributor_id')
                ->constrained('bibliographic_contributors')
                ->cascadeOnDelete();

            // author, editor, translator
            $table->string('role', 30);

            // urutan nama dalam citation
            $table->unsignedSmallInteger('position')->default(1);

            $table->timestamps();

            $table->unique(
                ['source_id', 'contributor_id', 'role', 'bsc_source_contributor_role_unique']
            );

            $table->index(
                ['source_id', 'contributor_id', 'role', 'bsc_source_role_position_index']
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bibliography_source_contributor');
    }
};
