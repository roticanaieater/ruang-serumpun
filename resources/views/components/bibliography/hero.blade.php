@props(['sourceCount' => 0])

<section id="top"
    class="relative min-h-[300px] sm:min-h-[340px] lg:min-h-[390px] pt-[72px] flex items-center justify-center bib-hero-fallback overflow-hidden">
    <!-- Gambar Latar Buku / Perpustakaan (dengan fallback otomatis bila offline) -->
    <img src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1920&q=80"
        alt="Deretan koleksi buku perpustakaan arsip" onerror="this.style.display='none';"
        class="absolute inset-0 w-full h-full object-cover object-center opacity-55 scale-[1.02]" />

    <!-- Overlay gelap identitas Serumpun (#1b242d) -->
    <div class="absolute inset-0 bg-serumpun-dark/75"></div>
    <div class="absolute inset-0 bg-gradient-to-b from-serumpun-dark/65 via-serumpun-dark/45 to-serumpun-dark/90"></div>

    <!-- Garis halus editorial di tepi bawah hero -->
    <div
        class="absolute bottom-0 inset-x-0 h-[3px] bg-gradient-to-r from-transparent via-serumpun-yellow/70 to-transparent">
    </div>

    <!-- Teks Hero -->
    <div class="relative z-10 max-w-3xl mx-auto px-5 sm:px-6 text-center py-12 sm:py-16">
        <p class="text-[11px] sm:text-xs font-semibold uppercase tracking-[0.26em] text-serumpun-yellow/90 mb-3">
            Katalog Rujukan Serumpun
        </p>
        <h1
            class="font-serif font-medium text-white text-4xl sm:text-6xl lg:text-[68px] tracking-[0.14em] leading-none uppercase">
            Bibliografi
        </h1>
        <p
            class="mt-4 sm:mt-5 text-sm sm:text-base lg:text-[17px] text-kelabu-5/90 font-normal leading-relaxed max-w-2xl mx-auto">
            Telusuri sumber rujukan primer dan sekunder yang menjadi landasan dokumentasi sejarah, budaya, bahasa,
            falsafah, tokoh, serta BangsaPedia Nusantara.
        </p>

        <!-- Statistik ringkas dinamis dari metadata database (bukan angka statis) -->
        <div
            class="mt-6 inline-flex flex-wrap items-center justify-center gap-x-4 gap-y-1.5 text-[11px] sm:text-xs text-kelabu-4 tracking-wide">
            <span class="inline-flex items-center gap-1.5">
                <span class="w-1.5 h-1.5 rounded-full bg-serumpun-yellow"></span>
                <strong id="hero-total-count" class="text-white font-semibold tabular-nums">
                    {{ $sourceCount }}
                </strong>
                <span>sumber terdaftar</span>
            </span>
            <span class="opacity-40" aria-hidden="true">•</span>
            <span id="hero-last-updated">Diperbarui Desember 2026</span>
        </div>
    </div>
</section>
