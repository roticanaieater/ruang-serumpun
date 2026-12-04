<section
  id="section-falsafah"
  aria-labelledby="falsafah-heading"
  data-headwear-base="{{ asset('images/icons/headwear') }}"
  class="bg-kelabu-5 dark:bg-serumpun-dark w-full overflow-hidden text-serumpun-dark dark:text-slate-100 font-sans antialiased selection:bg-serumpun-yellow selection:text-serumpun-dark transition-colors duration-300"
>
  <!-- 1. HEADER SECTION (Selaras dengan Ritme Terang/Gelap Section Budaya & Bergabung) -->
  <div class="pt-14 pb-10 px-4 sm:px-6 lg:px-8 text-center">
    <div class="max-w-3xl mx-auto">
      <!-- Penanda Rubrik Kecil -->
      <div class="inline-flex items-center gap-2.5 mb-3">
        <span class="h-[2px] w-6 bg-kuning-3 dark:bg-serumpun-yellow rounded-full"></span>
        <span class="text-xs font-semibold uppercase tracking-[0.22em] text-kuning-2 dark:text-serumpun-yellow">
          Warisan Pemikiran Nusantara
        </span>
        <span class="h-[2px] w-6 bg-kuning-3 dark:bg-serumpun-yellow rounded-full"></span>
      </div>

      <!-- Judul Utama Section -->
      <h2
        id="falsafah-heading"
        class="text-3xl sm:text-4xl md:text-5xl md:text-6xl font-serif font-extrabold tracking-wide uppercase text-serumpun-dark dark:text-white">
        Falsafah Bangsa
      </h2>

      <!-- Pengantar Singkat Kontemplatif -->
      <p class="mt-3 text-sm sm:text-base text-kelabu-2 dark:text-kelabu-4 max-w-xl mx-auto leading-relaxed">
        Menyelami pandangan hidup, nilai adat, dan pedoman luhur yang merajut jati diri masyarakat serumpun dari masa ke masa.
      </p>
    </div>
  </div>

  <!-- 2. FULL-BLEED QUOTE STAGE (Tinggi FIXED agar stabil di semua panjang kutipan) -->
  <div
    id="falsafah-stage"
    tabindex="0"
    class="relative w-full h-[590px] sm:h-[620px] md:h-[640px] bg-serumpun-dark dark:bg-kuning-5 text-white flex flex-col justify-between overflow-hidden select-none focus:outline-none"
    role="region"
    aria-roledescription="carousel"
    aria-label="Koleksi Falsafah Entitas Nusantara"
  >
    <!-- Lapisan Latar Belakang Foto Historis / Budaya Entitas (Cross-Fade + Slow Zoom) -->
    <div class="absolute inset-0 z-0 pointer-events-none">
      <div
        id="falsafah-bg-a"
        class="absolute inset-0 bg-cover bg-center grayscale contrast-110 transition-opacity duration-700 ease-out opacity-100 bg-zoom-active"
      ></div>
      <div
        id="falsafah-bg-b"
        class="absolute inset-0 bg-cover bg-center grayscale contrast-110 transition-opacity duration-700 ease-out opacity-0"
      ></div>

      <!-- Overlay Navy/Slate Khas Serumpun (#1b242d) -->
      <div
        class="absolute inset-0"
        style="background: linear-gradient(180deg, rgba(27,36,45,0.87) 0%, rgba(27,36,45,0.80) 48%, rgba(27,36,45,0.94) 100%);"
      ></div>
      <!-- Vignette tepi lembut -->
      <div
        class="absolute inset-0"
        style="background: radial-gradient(circle at center, transparent 48%, rgba(27,36,45,0.62) 100%);"
      ></div>
    </div>

    <!-- KONTEN UTAMA DI DALAM BANNER -->
    <div class="relative z-10 w-full h-full pt-5 sm:pt-7 pb-8 sm:pb-10 flex flex-col items-center justify-between text-center">

      <!-- A. VISUAL NAVIGATION: SENARAI PENUTUP KEPALA ADAT -->
      <div class="relative w-full h-[180px] sm:h-[210px] flex items-center justify-center shrink-0">
        <!-- Tombol Panah Kiri -->
        <button
          id="falsafah-btn-prev"
          type="button"
          aria-label="Falsafah sebelumnya"
          class="absolute left-3 sm:left-8 md:left-14 z-30 p-2.5 sm:p-3 rounded-full bg-serumpun-dark/70 border border-serumpun-middark text-kelabu-5 hover:text-serumpun-yellow hover:border-serumpun-yellow/60 hover:bg-serumpun-middark transition-all cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-serumpun-yellow"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
          </svg>
        </button>

        <!-- Jalur Senarai Topi Adat (Diisi dinamis oleh falsafah.js dari public/images/icons/headwear/*.svg) -->
        <div
          id="falsafah-hat-track"
          class="relative w-full h-full overflow-hidden"
          role="tablist"
          aria-label="Pilih entitas kebudayaan"
        ></div>

        <!-- Tombol Panah Kanan -->
        <button
          id="falsafah-btn-next"
          type="button"
          aria-label="Falsafah berikutnya"
          class="absolute right-3 sm:right-8 md:right-14 z-30 p-2.5 sm:p-3 rounded-full bg-serumpun-dark/70 border border-serumpun-middark text-kelabu-5 hover:text-serumpun-yellow hover:border-serumpun-yellow/60 hover:bg-serumpun-middark transition-all cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-serumpun-yellow"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
          </svg>
        </button>
      </div>

      <!-- B. BLOK KUTIPAN MANUSKRIP + TOMBOL CTA -->
      <div class="w-full flex-1 flex flex-col items-center justify-between min-h-0">
        <!-- Area Kutipan -->
        <div
          id="falsafah-quote-wrapper"
          class="quote-slide-fade w-full max-w-3xl mx-auto px-5 sm:px-8 flex-1 flex flex-col items-center justify-center overflow-hidden -mt-1 sm:-mt-2"
        >
          <!-- Aksara Daerah -->
          <div
            id="falsafah-quote-script"
            dir="rtl"
            class="font-jawi text-2xl sm:text-3xl md:text-[32px] text-parchment/90 leading-snug mb-1.5 tracking-wide drop-shadow-sm"
          >
            تقكن ملايو هيلغ د دنيا سلاڬي برڤڬڠ كڤد اسلام
          </div>

          <!-- Kutipan Falsafah Utama -->
          <blockquote class="relative max-w-3xl">
            <p
              id="falsafah-quote-text"
              class="font-serif italic font-semibold text-2xl sm:text-4xl md:text-[42px] text-white leading-[1.15] tracking-normal drop-shadow-md line-clamp-2"
            >
              “Takkan Melayu Hilang di Dunia Selagi Berpegang Kepada Islam”
            </p>
          </blockquote>

          <!-- Identitas Entitas & Konteks Sumber -->
          <div class="mt-2.5 inline-flex flex-wrap items-center justify-center gap-2 text-xs sm:text-sm font-semibold uppercase tracking-[0.18em] text-serumpun-yellow">
            <span id="falsafah-quote-entity">MELAYU</span>
            <span class="text-kelabu-4">•</span>
            <span id="falsafah-quote-origin" class="text-kelabu-5 font-medium">TRADISI KESULTANAN MELAKA</span>
          </div>

          <!-- Keterangan Singkat -->
          <p
            id="falsafah-quote-desc"
            class="mt-2 text-sm sm:text-base text-kelabu-5/90 max-w-2xl mx-auto leading-relaxed font-normal line-clamp-3"
          >
            Ungkapan yang masyhur dikaitkan dengan Laksamana Hang Tuah ini menegaskan bahwa kelangsungan tamadun dan maruah bangsa Melayu bertumpu pada teguhnya pegangan terhadap nilai keislaman.
          </p>
        </div>

        <!-- C. TOMBOL BACA SELENGKAPNYA -->
        <div class="w-full flex justify-center px-4 shrink-0 pt-2">
          <button
            id="falsafah-btn-read-more"
            type="button"
            class="group inline-flex items-center gap-2.5 px-7 py-2.5 sm:py-3 rounded-full bg-white text-serumpun-dark font-semibold text-sm tracking-wide shadow-lg hover:bg-serumpun-yellow hover:text-serumpun-dark transition-all duration-200 cursor-pointer focus:outline-none focus-visible:ring-2 focus-visible:ring-serumpun-yellow focus-visible:ring-offset-2 focus-visible:ring-offset-serumpun-dark"
          >
            <span>Baca selengkapnya</span>
            <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
          </button>
        </div>
      </div>
    </div>

    <!-- Info Sumber Gambar / Kredit Fotografer di Pojok Kanan Bawah -->
    <div
      id="falsafah-credit-badge"
      class="absolute bottom-3.5 right-4 sm:bottom-5 sm:right-8 z-20 inline-flex items-center gap-1.5 text-[11px] font-medium tracking-wide text-white/70 transition-opacity duration-300"
    >
      <svg class="h-3.5 w-3.5 shrink-0 text-white/80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z" />
      </svg>
      <span id="falsafah-bg-credit">Unsplash</span>
    </div>

    <!-- Garis Progres Tipis Autoplay -->
    <div class="absolute bottom-0 left-0 right-0 z-20 h-[2px] bg-serumpun-middark/40">
      <div
        id="falsafah-autoplay-progress"
        class="h-full bg-serumpun-yellow/80 transition-all duration-100 ease-linear"
        style="width: 0%;"
      ></div>
    </div>
  </div>

  <!-- =====================================================================
       MODAL BACAAN MENDALAM FALSAFAH
       ===================================================================== -->
  <div
    id="falsafah-detail-modal"
    class="fixed inset-0 z-[60] hidden items-center justify-center p-4 sm:p-6 bg-serumpun-dark/80 backdrop-blur-sm"
    role="dialog"
    aria-modal="true"
    aria-labelledby="falsafah-modal-title"
  >
    <div class="relative w-full max-w-2xl bg-parchment dark:bg-serumpun-middark text-serumpun-dark dark:text-slate-100 rounded-xl shadow-2xl border border-kelabu-5 dark:border-kelabu-2/40 overflow-hidden max-h-[88vh] flex flex-col">
      <!-- Header Modal Gelap -->
      <div class="bg-serumpun-dark text-white px-6 py-5 flex items-center justify-between border-b border-serumpun-middark">
        <div class="flex items-center gap-3.5">
          <div id="falsafah-modal-hat-preview" class="w-12 h-12 shrink-0 flex items-center justify-center text-serumpun-yellow"></div>
          <div>
            <span id="falsafah-modal-entity-badge" class="text-[11px] font-semibold uppercase tracking-[0.18em] text-serumpun-yellow">
              MELAYU
            </span>
            <h3 id="falsafah-modal-title" class="font-serif text-xl sm:text-2xl font-bold text-white leading-snug">
              Islam sebagai Teras Jati Diri Kemelayuan
            </h3>
          </div>
        </div>
        <button
          id="falsafah-btn-close-modal"
          type="button"
          aria-label="Tutup jendela bacaan"
          class="p-2 rounded-lg text-kelabu-4 hover:text-white hover:bg-serumpun-middark transition-colors cursor-pointer"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Isi Bacaan Manuskrip -->
      <div class="p-6 sm:p-8 overflow-y-auto custom-scroll space-y-5 leading-relaxed">
        <div class="p-4 rounded-lg bg-white dark:bg-serumpun-dark border border-kelabu-5 dark:border-serumpun-middark text-center">
          <p id="falsafah-modal-script" class="text-2xl text-serumpun-dark dark:text-parchment mb-2"></p>
          <p id="falsafah-modal-quote" class="font-serif italic text-xl sm:text-2xl font-bold text-serumpun-dark dark:text-white"></p>
        </div>

        <div id="falsafah-modal-essay" class="space-y-4 text-sm sm:text-base text-kelabu-1 dark:text-kelabu-5/90"></div>

        <div class="pt-4 border-t border-kelabu-5 dark:border-kelabu-2/30 flex flex-wrap items-center justify-between gap-2 text-xs text-kelabu-2 dark:text-kelabu-4">
          <span><strong>Konteks & Rujukan:</strong> <span id="falsafah-modal-source"></span></span>
          <span class="px-2.5 py-1 rounded bg-kuning-5/70 dark:bg-serumpun-yellow/20 text-kuning-1 dark:text-serumpun-yellow font-semibold">
            Ensiklopedia Falsafah Serumpun
          </span>
        </div>
      </div>
    </div>
  </div>
</section>