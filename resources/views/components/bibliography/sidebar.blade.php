<aside aria-label="Navigasi pencarian dan filter bibliografi"
    class="hidden lg:block sticky top-[100px] self-start border-l border-kelabu-4/70 dark:border-serumpun-middark pl-8 xl:pl-10 pb-4">
    <!-- 1. Kolom Pencarian Lokal (Penulis, Judul, Tahun, Penerbit, DOI, Kata Kunci) -->
    <div class="mb-6">
        <label for="sidebar-search-input" class="sr-only">Cari sumber referensi</label>
        <div class="relative">
            <svg class="w-4 h-4 text-kelabu-3 dark:text-kelabu-4 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"
                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <circle cx="11" cy="11" r="8" />
                <line x1="21" y1="21" x2="16.65" y2="16.65" />
            </svg>
            <input type="search" id="sidebar-search-input" placeholder="Cari penulis, judul, tahun, DOI..."
                autocomplete="off"
                class="w-full pl-9 pr-8 py-2.5 rounded-lg text-[13px] bg-white dark:bg-[#222c37] text-serumpun-dark dark:text-white placeholder:text-kelabu-3 dark:placeholder:text-kelabu-4 border border-kelabu-4/60 dark:border-serumpun-middark focus:outline-none focus:ring-2 focus:ring-kuning-3 dark:focus:ring-serumpun-yellow focus:border-transparent transition-shadow" />
            <button type="button" id="sidebar-search-clear"
                class="hidden absolute right-2.5 top-1/2 -translate-y-1/2 p-0.5 rounded text-kelabu-3 hover:text-serumpun-dark dark:hover:text-white"
                aria-label="Hapus kata kunci pencarian">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"
                    stroke-linecap="round">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>
        </div>
    </div>

    <!-- 2. Tile Navigasi Alfabet A–Z (Grid 6 kolom) -->
    <div class="mb-7">
        <div class="flex items-center justify-between mb-2.5">
            <span class="text-[11px] font-bold uppercase tracking-[0.14em] text-kelabu-2 dark:text-kelabu-4">
                Indeks Alfabet
            </span>
            <span id="sidebar-alpha-active-label"
                class="text-[11px] font-semibold text-kuning-2 dark:text-serumpun-yellow tabular-nums">
                Huruf A
            </span>
        </div>
        <div id="sidebar-alpha-grid" class="grid grid-cols-6 gap-2" role="navigation"
            aria-label="Lompat ke huruf bibliografi">
            <!-- Tile A–Z dirender oleh JS -->
        </div>
    </div>

    <!-- 3. Filter Kategori Garis Besar (Sejarah, Budaya, Bahasa) -->
    <div class="mb-7">
        <p class="text-[12.5px] font-bold text-serumpun-dark dark:text-kelabu-5 mb-3">
            Cari Berdasarkan Kategori:
        </p>
        <div class="space-y-1.5" id="sidebar-category-list">
            <!-- Sejarah (mencakup Sejarah, Riwayat Negeri, Tokoh) -->
            <button type="button" data-category="sejarah" aria-pressed="false"
                class="category-filter-btn group w-full flex items-center justify-between px-3 py-2 rounded-lg text-left transition-all border border-transparent hover:bg-white/80 dark:hover:bg-serumpun-middark/70"
                title="Mencakup Sejarah, Riwayat Negeri, dan Tokoh">
                <span class="flex items-center gap-2.5">
                    <svg class="w-5 h-5 shrink-0 text-serumpun-dark dark:text-kelabu-4 group-hover:text-kuning-2 dark:group-hover:text-serumpun-yellow transition-colors"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" />
                        <polyline points="12 7 12 12 15.5 14" />
                        <path d="M5.5 5.5L3 8" />
                    </svg>
                    <span class="text-[15.5px] font-bold tracking-tight">Sejarah</span>
                </span>
                <span class="cat-count text-[11px] font-semibold text-kelabu-3 dark:text-kelabu-4 tabular-nums">0</span>
            </button>

            <!-- Budaya (mencakup Budaya & Falsafah) -->
            <button type="button" data-category="budaya" aria-pressed="false"
                class="category-filter-btn group w-full flex items-center justify-between px-3 py-2 rounded-lg text-left transition-all border border-transparent hover:bg-white/80 dark:hover:bg-serumpun-middark/70"
                title="Mencakup Budaya, Adat, Kesenian, dan Falsafah">
                <span class="flex items-center gap-2.5">
                    <svg class="w-5 h-5 shrink-0 text-serumpun-dark dark:text-kelabu-4 group-hover:text-kuning-2 dark:group-hover:text-serumpun-yellow transition-colors"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="13.5" cy="6.5" r=".5" fill="currentColor" />
                        <circle cx="17.5" cy="10.5" r=".5" fill="currentColor" />
                        <circle cx="8.5" cy="7.5" r=".5" fill="currentColor" />
                        <circle cx="6.5" cy="12.5" r=".5" fill="currentColor" />
                        <path
                            d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z" />
                    </svg>
                    <span class="text-[15.5px] font-bold tracking-tight">Budaya</span>
                </span>
                <span class="cat-count text-[11px] font-semibold text-kelabu-3 dark:text-kelabu-4 tabular-nums">0</span>
            </button>

            <!-- Bahasa (mencakup Linguistik, Filologi, Aksara) -->
            <button type="button" data-category="bahasa" aria-pressed="false"
                class="category-filter-btn group w-full flex items-center justify-between px-3 py-2 rounded-lg text-left transition-all border border-transparent hover:bg-white/80 dark:hover:bg-serumpun-middark/70"
                title="Mencakup Bahasa, Linguistik, Sastra, dan Aksara">
                <span class="flex items-center gap-2.5">
                    <svg class="w-5 h-5 shrink-0 text-serumpun-dark dark:text-kelabu-4 group-hover:text-kuning-2 dark:group-hover:text-serumpun-yellow transition-colors"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="m5 8 6 6" />
                        <path d="m4 14 6-6 2-3" />
                        <path d="M2 5h12" />
                        <path d="M7 2h1" />
                        <path d="m22 22-5-10-5 10" />
                        <path d="M14 18h6" />
                    </svg>
                    <span class="text-[15.5px] font-bold tracking-tight">Bahasa</span>
                </span>
                <span
                    class="cat-count text-[11px] font-semibold text-kelabu-3 dark:text-kelabu-4 tabular-nums">0</span>
            </button>
        </div>
        <p class="mt-2 px-3 text-[11px] text-kelabu-3 dark:text-kelabu-4 leading-snug">
            *Sejarah mencakup Riwayat Negeri &amp; Tokoh; Budaya mencakup Falsafah.
        </p>
    </div>

    <!-- 4. Tombol Buka Modal Pilih Daerah -->
    <div>
        <button type="button" id="open-region-modal-btn"
            class="w-full inline-flex items-center justify-between gap-2 px-4 py-2.5 rounded-lg text-[13.5px] font-bold bg-serumpun-dark text-white hover:bg-serumpun-middark dark:bg-serumpun-yellow dark:text-serumpun-dark dark:hover:bg-kuning-4 shadow-sm transition-all focus:outline-none focus-visible:ring-2 focus-visible:ring-kuning-3">
            <span class="inline-flex items-center gap-2">
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                    <circle cx="12" cy="10" r="3" />
                </svg>
                <span>Pilih Berdasarkan Daerah</span>
            </span>
            <span id="sidebar-region-count"
                class="hidden min-w-[20px] h-5 px-1.5 rounded-full bg-serumpun-yellow text-serumpun-dark dark:bg-serumpun-dark dark:text-serumpun-yellow text-[11px] font-extrabold items-center justify-center tabular-nums">0</span>
        </button>

        <p id="sidebar-region-preview"
            class="hidden mt-2 text-[11.5px] text-kelabu-2 dark:text-kelabu-4 leading-snug"></p>
    </div>

    <!-- Catatan Arsitektur Ringkas -->
    <div
        class="mt-8 pt-5 border-t border-kelabu-4/40 dark:border-serumpun-middark text-[11px] text-kelabu-3 dark:text-kelabu-4 leading-relaxed">
        Setiap tautan DOI/URL mengarah langsung ke penerbit atau repositori asal demi menghormati hak cipta.
    </div>
</aside>
