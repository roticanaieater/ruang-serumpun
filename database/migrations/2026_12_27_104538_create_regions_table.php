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
        Schema::create('regions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('regions')
                ->nullOnDelete();

            $table->string('name', 150);
            $table->string('slug', 150)->unique();

            // country, province, state, federal territory, subregion
            $table->string('region_type', 40);

            // Indonesia, Malaysia, Lainnya
            $table->string('region_group', 30)->index();

            // kode negara ISO
            $table->char('country_code', 30)->nullable();

            $table->string('iso_code', 30)->nullable();

            // path asset bendera
            $table->string('flag_path', 255)->nullable();

            $table->unsignedSmallInteger('sort_order')->default(0);

            // parent seperti Indonesia dan Malaysia bukan pilihan langsung
            $table->boolean('is_selectable')->default(true);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->index(['parent_id', 'sort_order']);
            $table->index(['region_group', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('regions');
    }
};
