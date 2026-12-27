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
        Schema::create('bibliographic_contributors', function (Blueprint $table) {
            $table->id();
            

            // person or organization
            $table->string('contributor_type', 30)->default('person');
            $table->string('given_name', 150)->nullable();
            $table->string('family_name', 150)->nullable();

            // nama tunggal atau institusi
            $table->string('display_name', 255)->nullable();

            // nama khusus untuk pengurutan alphabet
            $table->string('sort_name', 255)->index();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bibliographic_contributors');
    }
};
