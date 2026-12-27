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
        Schema::create('bibliographic_sources', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code', 20)->unique(); // Identitas referensi, misalnya SRC-0001.
            $table->string('source_type', 40)->index(); // book, book_chapter, journal_article, archive, dan tipe berikutnya.
            $table->string('sort_key', 255)->index(); // Kunci pengurutan alfabet.

            // Metadata utama.
            $table->string('title', 500);
            $table->text('subtitle')->nullable();
            $table->string('container_title', 500)->nullable();
            $table->string('edition', 100)->nullable();

            // Metadata penerbitan
            $table->string('publisher', 255)->nullable();
            $table->string('publication_place', 255)->nullable();
            $table->unsignedSmallInteger('publication_year')->nullable();

            // Metadata jurnal.
            $table->string('volume', 50)->nullable();
            $table->string('issue', 50)->nullable();
            $table->string('page_range', 100)->nullable();

            // Identifikasi dan akses sumber
            $table->string('doi', 255)->nullable();
            $table->text('url')->nullable();

            // Metadata khusus arsip
            $table->string('archive_code', 255)->nullable();

            // Referensi baru belum otomatis terlihat secara publik
            $table->boolean('is_published')->default(false);

            $table->timestamps();

            $table->index(['is_published', 'sort_key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bibliographic_sources');
    }
};
