<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>{{ ($mode ?? 'register') === 'login' ? 'Masuk' : 'Bergabung' }} — Serumpunologi</title>

    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon/favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon/favicon-16x16.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Open+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/pages/auth.js'])
</head>

<body data-initial-mode="{{ $mode ?? 'register' }}"
    class="serumpun-parchment min-h-screen text-serumpun-dark antialiased selection:bg-serumpun-yellow selection:text-serumpun-dark">

    <div class="flex min-h-screen flex-col lg:flex-row">

        {{-- PANEL KIRI: GALERI 10 BUDAYA NUSANTARA ACAK --}}
        <aside
            class="relative h-52 w-full shrink-0 overflow-hidden bg-serumpun-dark sm:h-64 lg:sticky lg:top-0 lg:h-screen lg:w-[46%] xl:w-[48%]"
            aria-label="Galeri Budaya Nusantara">
            <div id="galleryStage" class="absolute inset-0"></div>
            <div
                class="pointer-events-none absolute inset-0 bg-gradient-to-t from-serumpun-dark via-serumpun-dark/35 to-serumpun-dark/50">
            </div>

            {{-- Logo Brand Serumpunologi (PNG 600x150) --}}
            <div class="relative z-10 flex items-center justify-between p-5 sm:p-8">
                <a href="{{ route('home') }}" class="inline-flex items-center transition-opacity hover:opacity-90">
                    <img id="brandLogoImg" src="{{ asset('images/logo/logo-white.png') }}" alt="Serumpunologi"
                        class="h-8 w-auto object-contain sm:h-10" />
                </a>

                <button id="shuffleGalleryBtn" type="button" title="Acak gambar budaya sekarang"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-white/20 bg-serumpun-dark/65 px-2.5 py-1.5 text-[11px] font-medium text-white/90 backdrop-blur-md transition hover:border-serumpun-yellow hover:text-serumpun-yellow">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    <span data-i18n="shuffleBtn">Acak Budaya</span>
                </button>
            </div>

            {{-- Caption Editorial & Kredit Fotografer --}}
            <div class="absolute inset-x-0 bottom-0 z-10 p-5 sm:p-8 lg:p-10">
                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                    <div class="max-w-md">
                        <h2 id="galleryTitle"
                            class="font-serif text-lg font-bold text-white sm:text-2xl lg:text-[1.7rem] lg:leading-snug">
                            Istana Basa Pagaruyung
                        </h2>
                        <p id="galleryCaption"
                            class="mt-1.5 hidden text-xs leading-relaxed text-white/80 sm:block sm:text-sm">
                            Arsitektur vernakular dengan atap gonjong menjulang, melambangkan filosofi alam takambang
                            jadi guru.
                        </p>
                    </div>

                    {{-- Ikon Kamera + Nama Fotografer --}}
                    <div
                        class="inline-flex shrink-0 items-center gap-1.5 text-[11px] font-medium tracking-wide text-white/70">
                        <svg class="h-3.5 w-3.5 shrink-0 text-white/80" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z" />
                        </svg>
                        <span id="galleryCredit">Nama Fotografer</span>
                    </div>
                </div>

                {{-- Indikator 10 titik galeri --}}
                <div id="galleryDots" class="mt-4 hidden items-center gap-1.5 lg:flex" aria-hidden="true"></div>
            </div>
        </aside>

        {{-- PANEL KANAN: TOP BAR & AREA INTERAKSI FORM --}}
        <main class="flex flex-1 flex-col justify-between px-5 py-5 sm:px-10 sm:py-7 lg:px-14 xl:px-20">

            <!-- TOP BAR: Kembali ke Homepage (Kiri) & Dropdown Pilihan Bahasa (Kanan) -->
            <header class="mx-auto flex w-full max-w-lg items-center justify-between gap-4">
                <!-- Tombol Kembali ke Homepage -->
                <a id="backToHomeLink" href="{{ route('home') }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-kelabu-5 bg-white px-3.5 py-2 text-xs font-semibold text-serumpun-dark shadow-xs transition hover:border-serumpun-dark hover:bg-serumpun-parchment sm:text-sm">
                    <svg class="h-4 w-4 text-serumpun-middark" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    <span data-i18n="backHome">Kembali ke Beranda</span>
                </a>

                <!-- Dropdown Pilihan Bahasa: Indonesia, Melayu, Inggris -->
                <div class="relative" id="langDropdownWrapper">
                    <button id="langDropdownBtn" type="button" aria-haspopup="listbox" aria-expanded="false"
                        class="inline-flex items-center gap-2 rounded-xl border border-kelabu-5 bg-white px-3.5 py-2 text-xs font-semibold text-serumpun-dark shadow-xs transition hover:border-serumpun-dark focus:outline-none focus:ring-2 focus:ring-serumpun-yellow sm:text-sm">
                        <img id="currentLangFlag" src="https://flagcdn.com/w40/id.png" alt="Bahasa Indonesia"
                            class="h-3.5 w-5 rounded-[2px] object-cover shadow-2xs" />
                        <span id="currentLangLabel">Indonesia</span>
                        <svg class="h-3.5 w-3.5 text-kelabu-3 transition-transform" id="langChevron" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>

                    <!-- Menu Pilihan Bahasa -->
                    <div id="langDropdownMenu" role="listbox"
                        class="absolute right-0 z-40 mt-2 hidden w-44 overflow-hidden rounded-xl border border-kelabu-5 bg-white py-1.5 shadow-xl">
                        <button type="button" data-lang="id"
                            class="lang-option flex w-full items-center justify-between px-3.5 py-2 text-left text-xs font-semibold text-serumpun-dark transition hover:bg-serumpun-parchment sm:text-sm">
                            <span class="flex items-center gap-2.5">
                                <img src="https://flagcdn.com/w40/id.png" alt="ID"
                                    class="h-3.5 w-5 rounded-[2px] object-cover" />
                                <span>Indonesia</span>
                            </span>
                            <span class="lang-check text-hijau-1">✓</span>
                        </button>
                        <button type="button" data-lang="ms"
                            class="lang-option flex w-full items-center justify-between px-3.5 py-2 text-left text-xs font-medium text-serumpun-middark transition hover:bg-serumpun-parchment sm:text-sm">
                            <span class="flex items-center gap-2.5">
                                <img src="https://flagcdn.com/w40/my.png" alt="MY"
                                    class="h-3.5 w-5 rounded-[2px] object-cover" />
                                <span>Melayu</span>
                            </span>
                            <span class="lang-check hidden text-hijau-1">✓</span>
                        </button>
                        <button type="button" data-lang="en"
                            class="lang-option flex w-full items-center justify-between px-3.5 py-2 text-left text-xs font-medium text-serumpun-middark transition hover:bg-serumpun-parchment sm:text-sm">
                            <span class="flex items-center gap-2.5">
                                <img src="https://flagcdn.com/w40/gb.png" alt="EN"
                                    class="h-3.5 w-5 rounded-[2px] object-cover" />
                                <span>English</span>
                            </span>
                            <span class="lang-check hidden text-hijau-1">✓</span>
                        </button>
                    </div>
                </div>
            </header>

            <!-- ======================================================================
           AREA TENGAH: FORM SIGN UP (2 TAHAP) & FORM LOG IN
           ====================================================================== -->
            <div class="mx-auto my-auto w-full max-w-lg py-8">

                <!-- ====================================================================
             VIEW A: FORM SIGN UP (2 TAHAP)
             ==================================================================== -->
                <div id="signupContainer">
          <!-- Progress Indicator -->
          <div class="mb-6">
            <div class="flex items-center justify-between text-xs font-bold tracking-wider uppercase">
              <span class="text-kuning-2" data-i18n="joinBadge">Bergabung dengan Serumpun</span>
              <span id="stepIndicatorText" class="text-serumpun-dark">Tahap 1 dari 2</span>
            </div>
            <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-kelabu-5">
              <div
                id="stepProgressBar"
                class="h-full w-1/2 rounded-full bg-serumpun-dark transition-all duration-500"
              ></div>
            </div>
          </div>

          <!-- ==================== TAHAP 1: KENALI ASAL-USULMU ==================== -->
          <form id="signupStep1Form" novalidate class="space-y-5">
            <div>
              <h1 class="font-sans text-3xl font-extrabold tracking-tight text-serumpun-dark sm:text-[2.15rem]" data-i18n="step1Title">
                Kenali asal-usulmu.
              </h1>
              <p class="mt-2 text-sm leading-relaxed text-kelabu-2" data-i18n="step1Subtitle">
                Setiap saudara memiliki latar belakang dan kisah yang berbeda. Ceritakan sedikit dari mana kamu berasal.
              </p>
            </div>

            <!-- BARIS 1 (2 KOLOM BERSEBELAHAN): NEGARA ASAL & PROVINSI / NEGERI -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
              <!-- KOLOM KIRI: PILIHAN NEGARA NUSANTARA + LAINNYA -->
              <div>
                <label class="mb-1.5 flex items-center justify-between text-xs font-bold tracking-wide text-serumpun-dark uppercase">
                  <span data-i18n="countryLabel">Negara Asal</span>
                  <span class="rounded bg-serumpun-yellow/40 px-1.5 py-0.5 text-[10px] font-bold text-serumpun-dark" data-i18n="requiredBadge">
                    Wajib
                  </span>
                </label>

                <div class="relative" id="nusantaraCountryWrapper">
                  <button
                    id="nusantaraCountryBtn"
                    type="button"
                    aria-haspopup="listbox"
                    aria-expanded="false"
                    class="flex w-full items-center justify-between rounded-xl border border-kelabu-4/70 bg-white px-3.5 py-3 text-left text-sm font-medium text-serumpun-dark shadow-2xs transition hover:border-serumpun-dark focus:border-serumpun-dark focus:outline-none focus:ring-3 focus:ring-serumpun-yellow/50"
                  >
                    <span id="selectedCountryDisplay" class="flex min-w-0 items-center gap-2.5 truncate text-kelabu-3">
                      <span class="truncate" data-i18n="selectCountryPlaceholder">Pilih negara...</span>
                    </span>
                    <svg class="ml-1.5 h-4 w-4 shrink-0 text-kelabu-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                  </button>

                  <!-- Dropdown List Negara Nusantara + Lainnya -->
                  <div
                    id="nusantaraCountryMenu"
                    role="listbox"
                    class="custom-scroll absolute left-0 z-30 mt-2 hidden max-h-72 w-72 overflow-y-auto rounded-xl border border-kelabu-5 bg-white p-1.5 shadow-2xl sm:w-80"
                  >
                    <!-- Diisi dinamis oleh JS -->
                  </div>
                </div>
                <p id="countryError" class="mt-1.5 hidden text-xs font-medium text-merah-2"></p>
              </div>

              <!-- KOLOM KANAN: PROVINSI / NEGERI / WILAYAH -->
              <div>
                <label class="mb-1.5 flex items-center justify-between text-xs font-bold tracking-wide text-serumpun-dark uppercase">
                  <span data-i18n="provinceLabel">Provinsi / Negeri</span>
                  <span
                    id="provinceRequirementBadge"
                    class="rounded bg-serumpun-yellow/40 px-1.5 py-0.5 text-[10px] font-bold text-serumpun-dark"
                    data-i18n="requiredBadge"
                  >
                    Wajib
                  </span>
                </label>

                <!-- Mode Dropdown (Untuk 6 Negara Nusantara) -->
                <div class="relative" id="provinceDropdownWrapper">
                  <button
                    id="provinceDropdownBtn"
                    type="button"
                    disabled
                    aria-haspopup="listbox"
                    aria-expanded="false"
                    class="flex w-full items-center justify-between rounded-xl border border-kelabu-4/70 bg-white px-3.5 py-3 text-left text-sm font-medium text-serumpun-dark transition enabled:hover:border-serumpun-dark enabled:focus:border-serumpun-dark enabled:focus:outline-none enabled:focus:ring-3 enabled:focus:ring-serumpun-yellow/50 disabled:cursor-not-allowed disabled:bg-kelabu-5/50 disabled:text-kelabu-3"
                  >
                    <span id="selectedProvinceDisplay" class="truncate" data-i18n="selectProvinceDisabled">
                      Pilih negara dulu
                    </span>
                    <svg class="ml-1.5 h-4 w-4 shrink-0 text-kelabu-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                  </button>

                  <div
                    id="provinceDropdownMenu"
                    class="absolute right-0 z-30 mt-2 hidden w-72 overflow-hidden rounded-xl border border-kelabu-5 bg-white shadow-2xl sm:w-80"
                  >
                    <div class="border-b border-kelabu-5 p-2">
                      <input
                        id="provinceSearchInput"
                        type="text"
                        autocomplete="off"
                        placeholder="Cari provinsi / negeri..."
                        class="w-full rounded-lg border border-kelabu-5 bg-serumpun-ivory px-3 py-2 text-xs text-serumpun-dark focus:border-serumpun-dark focus:outline-none sm:text-sm"
                      />
                    </div>
                    <div id="provinceList" class="custom-scroll max-h-56 overflow-y-auto p-1.5"></div>
                  </div>
                </div>

                <!-- Mode Input Opsional (Muncul saat Negara = Lainnya / Luar Nusantara) -->
                <div id="optionalRegionInputWrapper" class="hidden">
                  <input
                    id="optionalRegionInput"
                    type="text"
                    placeholder="Wilayah / State (Opsional)"
                    class="w-full rounded-xl border border-kelabu-4/70 bg-white px-3.5 py-3 text-sm text-serumpun-dark placeholder:text-kelabu-3 focus:border-serumpun-dark focus:outline-none focus:ring-3 focus:ring-serumpun-yellow/50"
                  />
                </div>

                <p id="provinceError" class="mt-1.5 hidden text-xs font-medium text-merah-2"></p>
              </div>

              <!-- CONDITIONAL SEARCHABLE DROPDOWN: NEGARA DI LUAR NUSANTARA (SPAN 2 KOLOM SAAT PILIH "LAINNYA") -->
              <div id="otherCountrySection" class="hidden rounded-xl border border-kuning-3/40 bg-serumpun-parchment/70 p-4 transition-all sm:col-span-2">
                <label class="mb-1.5 flex items-center justify-between text-xs font-bold tracking-wide text-serumpun-dark uppercase">
                  <span data-i18n="otherCountryLabel">Pilih Negara (Luar Nusantara)</span>
                  <span class="rounded bg-serumpun-yellow/50 px-1.5 py-0.5 text-[10px] font-bold text-serumpun-dark" data-i18n="requiredBadge">
                    Wajib
                  </span>
                </label>

                <div class="relative" id="globalCountryWrapper">
                  <button
                    id="globalCountryBtn"
                    type="button"
                    aria-haspopup="listbox"
                    aria-expanded="false"
                    class="flex w-full items-center justify-between rounded-xl border border-kelabu-4/70 bg-white px-4 py-2.5 text-left text-sm font-medium text-serumpun-dark transition hover:border-serumpun-dark focus:border-serumpun-dark focus:outline-none focus:ring-3 focus:ring-serumpun-yellow/50"
                  >
                    <span id="selectedGlobalCountryDisplay" class="flex items-center gap-3 text-kelabu-3">
                      <span data-i18n="searchGlobalPlaceholder">Cari dan pilih negara...</span>
                    </span>
                    <svg class="h-4 w-4 shrink-0 text-kelabu-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                  </button>

                  <!-- Searchable Dropdown Menu untuk Negara Global -->
                  <div
                    id="globalCountryMenu"
                    class="absolute left-0 right-0 z-30 mt-2 hidden overflow-hidden rounded-xl border border-kelabu-5 bg-white shadow-2xl"
                  >
                    <div class="border-b border-kelabu-5 p-2">
                      <input
                        id="globalCountrySearchInput"
                        type="text"
                        autocomplete="off"
                        placeholder="Ketik nama negara (mis. United States, Australia, Thailand)..."
                        class="w-full rounded-lg border border-kelabu-5 bg-serumpun-ivory px-3 py-2 text-xs text-serumpun-dark focus:border-serumpun-dark focus:outline-none sm:text-sm"
                      />
                    </div>
                    <div id="globalCountryList" class="custom-scroll max-h-56 overflow-y-auto p-1.5"></div>
                  </div>
                </div>
                <p id="otherCountryError" class="mt-1.5 hidden text-xs font-medium text-merah-2"></p>
              </div>
            </div>

            <!-- BARIS 2 (SPAN 2 KOLOM PENUH): PENCARIAN & AUTOFILL SUKU BANGSA -->
            <div id="tribeFieldSection">
              <label for="tribeSearchInput" class="mb-1.5 flex items-center justify-between text-xs font-bold tracking-wide text-serumpun-dark uppercase">
                <span data-i18n="tribeLabel">Suku Bangsa</span>
                <span
                  id="tribeRequirementBadge"
                  class="rounded bg-serumpun-yellow/40 px-1.5 py-0.5 text-[10px] font-bold text-serumpun-dark"
                  data-i18n="requiredBadge"
                >
                  Wajib
                </span>
              </label>

              <div class="relative" id="tribeAutocompleteWrapper">
                <!-- Kotak Input + Tag Suku Terpilih -->
                <div
                  id="tribeInputBox"
                  class="flex min-h-[48px] flex-wrap items-center gap-1.5 rounded-xl border border-kelabu-4/70 bg-white px-3.5 py-2 shadow-2xs transition focus-within:border-serumpun-dark focus-within:ring-3 focus-within:ring-serumpun-yellow/50"
                >
                  <!-- Wadah chip/tag suku terpilih -->
                  <div id="selectedTribesContainer" class="flex flex-wrap items-center gap-1.5"></div>

                  <!-- Input pencarian autofill -->
                  <input
                    id="tribeSearchInput"
                    type="text"
                    autocomplete="off"
                    placeholder="Ketik nama suku (mis. Minangkabau, Sunda, Melayu Palembang)..."
                    class="min-w-[180px] flex-1 bg-transparent py-1 text-sm text-serumpun-dark placeholder:text-kelabu-3 focus:outline-none disabled:cursor-not-allowed"
                  />

                  <!-- Indikator jumlah terpilih (muncul saat mode multi-suku aktif) -->
                  <span
                    id="tribeCountBadge"
                    class="hidden rounded-md bg-serumpun-parchment px-2 py-0.5 text-[11px] font-bold text-serumpun-middark"
                  >
                    0/3
                  </span>
                </div>

                <!-- Dropdown Rekomendasi Suku A-Z dengan Bold Substring Match -->
                <div
                  id="tribeAutocompleteMenu"
                  role="listbox"
                  class="custom-scroll absolute left-0 right-0 z-30 mt-2 hidden max-h-60 overflow-y-auto rounded-xl border border-kelabu-5 bg-white p-1.5 shadow-2xl"
                >
                  <!-- Diisi dinamis oleh JS -->
                </div>
              </div>

              <!-- Checklist Keturunan 2-3 Suku -->
              <label class="mt-2.5 flex cursor-pointer items-center gap-2.5 select-none">
                <input
                  id="multiTribeCheckbox"
                  type="checkbox"
                  class="h-4 w-4 rounded border-kelabu-4 text-serumpun-dark focus:ring-serumpun-yellow"
                />
                <span class="text-xs font-medium text-serumpun-middark" data-i18n="tribeMultiCheckbox">
                  Saya memiliki lebih dari satu keturunan suku (dapat mendata 2–3 suku)
                </span>
              </label>

              <p id="tribeHelperText" class="mt-1 text-[11px] text-kelabu-2" data-i18n="tribeHelperText">
                Pilih dari daftar suku Nusantara yang tersedia agar pendataan komunitas seragam.
              </p>
              <p id="tribeError" class="mt-1 hidden text-xs font-medium text-merah-2"></p>
            </div>

            <!-- 3. TANGGAL LAHIR (KALENDER INTERAKTIF DENGAN PILIHAN CEPAT TAHUN & BULAN) -->
            <div>
              <label class="mb-1.5 flex items-center justify-between text-xs font-bold tracking-wide text-serumpun-dark uppercase">
                <span data-i18n="dobLabel">Tanggal Lahir</span>
                <span class="rounded bg-serumpun-yellow/40 px-1.5 py-0.5 text-[10px] font-bold text-serumpun-dark" data-i18n="requiredBadge">
                  Wajib
                </span>
              </label>

              <div class="relative" id="dobCalendarWrapper">
                <button
                  id="dobTriggerBtn"
                  type="button"
                  aria-haspopup="dialog"
                  aria-expanded="false"
                  class="flex w-full items-center justify-between rounded-xl border border-kelabu-4/70 bg-white px-4 py-3 text-left text-sm font-medium text-serumpun-dark shadow-2xs transition hover:border-serumpun-dark focus:border-serumpun-dark focus:outline-none focus:ring-3 focus:ring-serumpun-yellow/50"
                >
                  <span id="dobDisplayValue" class="text-kelabu-3" data-i18n="dobPlaceholder">
                    Pilih tanggal dari kalender (HH / BB / TTTT)
                  </span>
                  <svg class="h-4 w-4 shrink-0 text-serumpun-middark" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                  </svg>
                </button>

                <!-- Popover Kalender Custom (Tahun, Bulan, dan Tanggal) -->
                <div
                  id="dobCalendarPopover"
                  role="dialog"
                  aria-label="Kalender Tanggal Lahir"
                  class="absolute left-0 right-0 z-30 mt-2 hidden rounded-2xl border border-kelabu-5 bg-white p-4 shadow-2xl sm:w-80"
                >
                  <!-- Header Pemilih Bulan & Tahun Cepat -->
                  <div class="mb-3 flex items-center justify-between gap-2">
                    <select
                      id="calMonthSelect"
                      aria-label="Pilih Bulan"
                      class="w-1/2 rounded-lg border border-kelabu-5 bg-serumpun-parchment/60 px-2.5 py-1.5 text-xs font-bold text-serumpun-dark focus:border-serumpun-dark focus:outline-none"
                    ></select>

                    <select
                      id="calYearSelect"
                      aria-label="Pilih Tahun"
                      class="w-1/2 rounded-lg border border-kelabu-5 bg-serumpun-parchment/60 px-2.5 py-1.5 text-xs font-bold text-serumpun-dark focus:border-serumpun-dark focus:outline-none"
                    ></select>
                  </div>

                  <!-- Nama Hari -->
                  <div class="mb-1.5 grid grid-cols-7 text-center text-[11px] font-bold text-kelabu-3">
                    <span>Min</span>
                    <span>Sen</span>
                    <span>Sel</span>
                    <span>Rab</span>
                    <span>Kam</span>
                    <span>Jum</span>
                    <span>Sab</span>
                  </div>

                  <!-- Grid Tanggal -->
                  <div id="calDaysGrid" class="grid grid-cols-7 gap-1 text-center text-xs"></div>
                </div>
              </div>

              <p class="mt-1.5 flex items-center gap-1.5 text-[11px] text-kelabu-2">
                <svg class="h-3.5 w-3.5 shrink-0 text-kelabu-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                </svg>
                <span data-i18n="dobPrivacyNote">Hanya untuk statistik demografi komunitas dan tidak ditampilkan secara publik.</span>
              </p>
              <p id="dobError" class="mt-1 hidden text-xs font-medium text-merah-2"></p>
            </div>

            <!-- TOMBOL LANJUTKAN KE TAHAP 2 -->
            <div class="pt-2">
              <button
                type="submit"
                class="group flex w-full items-center justify-center gap-2.5 rounded-xl bg-serumpun-dark px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-serumpun-dark/15 transition hover:bg-serumpun-middark focus:outline-none focus:ring-4 focus:ring-serumpun-yellow/60"
              >
                <span data-i18n="continueBtn">Lanjutkan</span>
                <svg class="h-4 w-4 text-serumpun-yellow transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                  <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
              </button>
            </div>
          </form>

          <!-- ==================== TAHAP 2: PEMBUATAN AKUN ==================== -->
          <form id="signupStep2Form" novalidate class="hidden space-y-4">
            <div class="mb-2">
              <button
                id="backToStep1Btn"
                type="button"
                class="mb-3 inline-flex items-center gap-1.5 text-xs font-bold text-kelabu-2 transition hover:text-serumpun-dark"
              >
                <span>←</span>
                <span data-i18n="backStep1">Ubah data asal-usul</span>
              </button>
              <h1 class="font-serif text-3xl font-extrabold tracking-tight text-serumpun-dark sm:text-[2.1rem]" data-i18n="step2Title">
                Selamat datang, Saudara Serumpun!
              </h1>
              <p class="mt-1.5 text-sm text-kelabu-2" data-i18n="step2Subtitle">
                Satu langkah lagi untuk terhubung dan bertukar wawasan budaya Nusantara.
              </p>
            </div>

            <!-- Ringkasan singkat Tahap 1 -->
            <div id="step1SummaryPill" class="flex flex-wrap items-center gap-2 rounded-xl border border-kelabu-5 bg-serumpun-parchment/75 px-3.5 py-2 text-xs font-medium text-serumpun-dark"></div>

            <!-- Nama Tampilan -->
            <div>
              <label for="fullNameInput" class="mb-1.5 block text-xs font-bold tracking-wide text-serumpun-dark uppercase" data-i18n="nameLabel">
                Nama Tampilan
              </label>
              <input
                id="fullNameInput"
                type="text"
                required
                placeholder="Nama yang ingin ditampilkan di komunitas"
                class="w-full rounded-xl border border-kelabu-4/70 bg-white px-4 py-3 text-sm text-serumpun-dark placeholder:text-kelabu-3 focus:border-serumpun-dark focus:outline-none focus:ring-3 focus:ring-serumpun-yellow/50"
              />
              <p id="nameError" class="mt-1 hidden text-xs font-medium text-merah-2"></p>
            </div>

            <!-- Alamat Email -->
            <div>
              <label for="signupEmailInput" class="mb-1.5 block text-xs font-bold tracking-wide text-serumpun-dark uppercase" data-i18n="emailLabel">
                Alamat Email
              </label>
              <input
                id="signupEmailInput"
                type="email"
                required
                placeholder="nama@email.com"
                class="w-full rounded-xl border border-kelabu-4/70 bg-white px-4 py-3 text-sm text-serumpun-dark placeholder:text-kelabu-3 focus:border-serumpun-dark focus:outline-none focus:ring-3 focus:ring-serumpun-yellow/50"
              />
              <p id="emailError" class="mt-1 hidden text-xs font-medium text-merah-2"></p>
            </div>

            <!-- Kata Sandi + Toggle Show/Hide -->
            <div>
              <label for="signupPasswordInput" class="mb-1.5 block text-xs font-bold tracking-wide text-serumpun-dark uppercase" data-i18n="passwordLabel">
                Kata Sandi
              </label>
              <div class="relative">
                <input
                  id="signupPasswordInput"
                  type="password"
                  required
                  placeholder="Minimal 8 karakter (huruf & angka)"
                  class="w-full rounded-xl border border-kelabu-4/70 bg-white py-3 pr-11 pl-4 text-sm text-serumpun-dark placeholder:text-kelabu-3 focus:border-serumpun-dark focus:outline-none focus:ring-3 focus:ring-serumpun-yellow/50"
                />
                <button
                  type="button"
                  data-toggle-pwd="signupPasswordInput"
                  aria-label="Tampilkan kata sandi"
                  class="absolute inset-y-0 right-3 flex items-center text-kelabu-3 hover:text-serumpun-dark"
                >
                  <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  </svg>
                </button>
              </div>
              <!-- Indikator syarat password -->
              <div class="mt-1.5 flex flex-wrap gap-3 text-[11px] text-kelabu-3">
                <span id="pwdRuleLen">• Min. 8 karakter</span>
                <span id="pwdRuleNum">• Mengandung angka</span>
              </div>
              <p id="passwordError" class="mt-1 hidden text-xs font-medium text-merah-2"></p>
            </div>

            <!-- Konfirmasi Kata Sandi + Feedback Real-time -->
            <div>
              <label for="signupConfirmInput" class="mb-1.5 block text-xs font-bold tracking-wide text-serumpun-dark uppercase" data-i18n="confirmPasswordLabel">
                Konfirmasi Kata Sandi
              </label>
              <div class="relative">
                <input
                  id="signupConfirmInput"
                  type="password"
                  required
                  placeholder="Masukkan kembali kata sandi"
                  class="w-full rounded-xl border border-kelabu-4/70 bg-white py-3 pr-11 pl-4 text-sm text-serumpun-dark placeholder:text-kelabu-3 focus:border-serumpun-dark focus:outline-none focus:ring-3 focus:ring-serumpun-yellow/50"
                />
                <button
                  type="button"
                  data-toggle-pwd="signupConfirmInput"
                  aria-label="Tampilkan konfirmasi kata sandi"
                  class="absolute inset-y-0 right-3 flex items-center text-kelabu-3 hover:text-serumpun-dark"
                >
                  <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  </svg>
                </button>
              </div>
              <p id="confirmMatchStatus" class="mt-1 hidden text-[11px] font-medium"></p>
            </div>

            <!-- Checkbox Newsletter (Tidak dicentang secara default sesuai best practice UX) -->
            <label class="flex cursor-pointer items-start gap-3 pt-1">
              <input
                id="newsletterCheckbox"
                type="checkbox"
                class="mt-0.5 h-4 w-4 rounded border-kelabu-4 text-serumpun-dark focus:ring-serumpun-yellow"
              />
              <span class="text-xs leading-relaxed text-kelabu-2" data-i18n="newsletterLabel">
                Saya bersedia menerima buletin sejarah, budaya, dan pembaruan komunitas Serumpun melalui email.
              </span>
            </label>

            <!-- Tombol Submit Daftar -->
            <div class="pt-2">
              <button
                type="submit"
                class="flex w-full items-center justify-center gap-2 rounded-xl bg-serumpun-dark px-6 py-3.5 text-sm font-bold text-serumpun-yellow shadow-lg shadow-serumpun-dark/15 transition hover:bg-serumpun-middark focus:outline-none focus:ring-4 focus:ring-serumpun-yellow/60"
              >
                <span data-i18n="submitJoinBtn">Bergabung dengan Serumpun</span>
              </button>
              <p class="mt-2.5 text-center text-[11px] text-kelabu-3" data-i18n="termsNote">
                Dengan bergabung, kamu menyetujui Syarat &amp; Ketentuan serta Kebijakan Privasi Serumpunologi.
              </p>
            </div>
          </form>

          <!-- ==================== STATE SUKSES PENDAFTARAN ==================== -->
          <div id="signupSuccessPanel" class="hidden rounded-2xl border border-hijau-2/40 bg-white p-6 shadow-lg sm:p-8">
            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-hijau-5 text-hijau-1">
              <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
              </svg>
            </div>
            <h2 class="mt-4 font-serif text-2xl font-bold text-serumpun-dark">
              Salam Serumpun, <span id="successMemberName">Saudara</span>!
            </h2>
            <p class="mt-2 text-sm leading-relaxed text-kelabu-2">
              Akunmu telah terdaftar. Kami telah mengirimkan tautan verifikasi ke
              <strong id="successMemberEmail" class="text-serumpun-dark">email@anda.com</strong>.
              Setelah masuk, kamu juga dapat menambahkan identitas suku etnis (bisa lebih dari satu) di halaman profilmu.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
              <button
                id="resetDemoBtn"
                type="button"
                class="rounded-xl bg-serumpun-dark px-5 py-2.5 text-xs font-bold text-serumpun-yellow transition hover:bg-serumpun-middark"
              >
                Ulangi Simulasi Form
              </button>
            </div>
          </div>

          <!-- PENGALIHAN KE HALAMAN LOG IN (DI PALING BAWAH) -->
          <div id="switchToLoginBox" class="mt-7 border-t border-kelabu-5 pt-5 text-center">
            <p class="text-sm text-kelabu-2">
              <span data-i18n="alreadyHaveAccount">Sudah memiliki akun?</span>
              <button
                id="goToLoginBtn"
                type="button"
                class="ml-1 font-bold text-serumpun-dark underline decoration-serumpun-yellow decoration-2 underline-offset-4 transition hover:text-kuning-2"
                data-i18n="loginLinkText"
              >
                Masuk (Log in)
              </button>
            </p>
          </div>
        </div>

                <!-- ====================================================================
             VIEW B: FORM LOG IN (SATU TAHAP, LAYOUT & IDENTITAS SERAGAM)
             ==================================================================== -->
                <div id="loginContainer" class="hidden">
                    <div class="mb-6">
                        <span
                            class="inline-block rounded bg-serumpun-yellow/45 px-2.5 py-0.5 text-[11px] font-bold tracking-wider text-serumpun-dark uppercase"
                            data-i18n="loginBadge">
                            Portal Anggota Serumpun
                        </span>
                        <h1 class="mt-2 font-serif text-3xl font-extrabold tracking-tight text-serumpun-dark sm:text-[2.15rem]"
                            data-i18n="loginTitle">
                            Selamat Datang Kembali!
                        </h1>
                        <p class="mt-2 text-sm text-kelabu-2" data-i18n="loginSubtitle">
                            Masuk untuk melanjutkan diskusi budaya, sejarah, dan jejaring Nusantara.
                        </p>
                    </div>

                    <form id="loginForm" novalidate class="space-y-4">
                        <div>
                            <label for="loginEmailInput"
                                class="mb-1.5 block text-xs font-bold tracking-wide text-serumpun-dark uppercase"
                                data-i18n="emailLabel">
                                Alamat Email
                            </label>
                            <input id="loginEmailInput" type="email" required placeholder="nama@email.com"
                                class="w-full rounded-xl border border-kelabu-4/70 bg-white px-4 py-3 text-sm text-serumpun-dark placeholder:text-kelabu-3 focus:border-serumpun-dark focus:outline-none focus:ring-3 focus:ring-serumpun-yellow/50" />
                        </div>

                        <div>
                            <div class="mb-1.5 flex items-center justify-between">
                                <label for="loginPasswordInput"
                                    class="text-xs font-bold tracking-wide text-serumpun-dark uppercase"
                                    data-i18n="passwordLabel">
                                    Kata Sandi
                                </label>
                                <a href="#lupa-sandi" class="text-xs font-semibold text-kuning-2 hover:underline"
                                    data-i18n="forgotPwd">
                                    Lupa kata sandi?
                                </a>
                            </div>
                            <div class="relative">
                                <input id="loginPasswordInput" type="password" required
                                    placeholder="Masukkan kata sandi"
                                    class="w-full rounded-xl border border-kelabu-4/70 bg-white py-3 pr-11 pl-4 text-sm text-serumpun-dark placeholder:text-kelabu-3 focus:border-serumpun-dark focus:outline-none focus:ring-3 focus:ring-serumpun-yellow/50" />
                                <button type="button" data-toggle-pwd="loginPasswordInput"
                                    aria-label="Tampilkan kata sandi"
                                    class="absolute inset-y-0 right-3 flex items-center text-kelabu-3 hover:text-serumpun-dark">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                        stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <p id="loginFeedbackMsg"
                            class="hidden rounded-xl border border-hijau-2/40 bg-hijau-5/50 px-4 py-2.5 text-xs font-semibold text-hijau-1">
                        </p>

                        <div class="pt-2">
                            <button type="submit"
                                class="w-full rounded-xl bg-serumpun-dark px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-serumpun-dark/15 transition hover:bg-serumpun-middark focus:outline-none focus:ring-4 focus:ring-serumpun-yellow/60"
                                data-i18n="loginBtn">
                                Masuk Sekarang
                            </button>
                        </div>
                    </form>

                    <!-- Pengalihan kembali ke Sign Up -->
                    <div class="mt-7 border-t border-kelabu-5 pt-5 text-center">
                        <p class="text-sm text-kelabu-2">
                            <span data-i18n="noAccountYet">Belum menjadi anggota Serumpun?</span>
                            <button id="goToSignupBtn" type="button"
                                class="ml-1 font-bold text-serumpun-dark underline decoration-serumpun-yellow decoration-2 underline-offset-4 transition hover:text-kuning-2"
                                data-i18n="signupLinkText">
                                Daftar sekarang
                            </button>
                        </p>
                    </div>
                </div>

            </div>

            <!-- Footer Hak Cipta Ringkas -->
            <footer class="mx-auto w-full max-w-lg text-center text-[11px] text-kelabu-3 sm:text-left">
                &copy; 2026 Serumpunologi &bull; Merajut Ingatan, Melampaui Batas.
            </footer>
        </main>
    </div>

</body>

</html>
