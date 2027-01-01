@props([
    'indonesiaRegions',
    'malaysiaStates',
    'malaysiaFederalTerritories',
    'otherRegions',
])

<div id="region-modal" class="fixed inset-0 z-[60] hidden" role="dialog" aria-modal="true"
    aria-labelledby="region-modal-title">
    <!-- Backdrop -->
    <div id="region-modal-backdrop"
        class="bib-modal-backdrop absolute inset-0 bg-serumpun-dark/70 backdrop-blur-[3px] opacity-0"></div>

    <!-- Wrapper Posisi Modal -->
    <div class="absolute inset-0 flex items-center justify-center p-3 sm:p-6 pointer-events-none">
        <div id="region-modal-dialog"
            class="bib-modal-dialog pointer-events-auto w-full max-w-[960px] max-h-[88vh] flex flex-col rounded-2xl sm:rounded-3xl bg-white dark:bg-[#202933] text-serumpun-dark dark:text-kelabu-5 border border-kelabu-4/40 dark:border-serumpun-middark shadow-2xl overflow-hidden opacity-0 scale-[0.97]">
            <!-- Header Modal: Kiri Judul, Kanan Slider Negara + Tombol Tutup -->
            <div
                class="px-5 sm:px-8 pt-5 sm:pt-7 pb-4 border-b border-kelabu-5 dark:border-serumpun-middark flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center justify-between gap-3">
                    <h2 id="region-modal-title"
                        class="font-sans font-extrabold text-xl sm:text-2xl tracking-[0.06em] uppercase text-serumpun-dark dark:text-white">
                        Pilih Daerah
                    </h2>
                    <!-- Tombol Close khusus mobile -->
                    <button type="button" id="region-modal-close-mobile"
                        class="sm:hidden p-1.5 rounded-lg text-kelabu-3 hover:text-serumpun-dark dark:hover:text-white hover:bg-kelabu-5 dark:hover:bg-serumpun-middark"
                        aria-label="Tutup jendela pilih daerah">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                            stroke-linecap="round">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                    </button>
                </div>

                <div class="flex items-center gap-3 self-stretch sm:self-auto">
                    <!-- Segmented Slider Control -->
                    <div role="tablist" aria-label="Pilih kawasan negara" id="region-slider-tablist"
                        class="relative inline-grid grid-cols-3 flex-1 sm:flex-none sm:w-[340px] p-1 rounded-full bg-serumpun-dark dark:bg-[#141b22] border border-serumpun-middark">
                        <!-- Sliding Indicator Pill -->
                        <span id="region-slider-thumb" aria-hidden="true"
                            class="absolute top-1 bottom-1 left-1 rounded-full bg-white dark:bg-serumpun-yellow shadow-sm pointer-events-none"
                            style="width: calc((100% - 8px) / 3); transform: translateX(0px);"></span>

                        <button type="button" role="tab" data-tab="indonesia" aria-selected="true"
                            class="region-tab-btn relative z-10 py-1.5 px-3 rounded-full text-xs sm:text-[13px] font-bold transition-colors text-serumpun-dark">
                            Indonesia
                        </button>
                        <button type="button" role="tab" data-tab="malaysia" aria-selected="false"
                            class="region-tab-btn relative z-10 py-1.5 px-3 rounded-full text-xs sm:text-[13px] font-bold transition-colors text-white/80 hover:text-white">
                            Malaysia
                        </button>
                        <button type="button" role="tab" data-tab="lainnya" aria-selected="false"
                            class="region-tab-btn relative z-10 py-1.5 px-3 rounded-full text-xs sm:text-[13px] font-bold transition-colors text-white/80 hover:text-white">
                            Lainnya
                        </button>
                    </div>

                    <!-- Tombol Close Desktop -->
                    <button type="button" id="region-modal-close-btn"
                        class="hidden sm:inline-flex p-2 rounded-full text-kelabu-3 hover:text-serumpun-dark dark:hover:text-white hover:bg-kelabu-5 dark:hover:bg-serumpun-middark transition-colors"
                        aria-label="Tutup jendela pilih daerah" title="Tutup (Esc)">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
                            stroke-linecap="round">
                            <line x1="18" y1="6" x2="6" y2="18" />
                            <line x1="6" y1="6" x2="18" y2="18" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Isi Tab (Scrollable secara rapi bila layar pendek) -->
            <div class="flex-1 overflow-y-auto px-5 sm:px-8 py-5 sm:py-6">

                <!-- Panel 1: INDONESIA (38 Provinsi) -->
                <div id="tab-panel-indonesia" role="tabpanel" class="region-tab-panel">
                    <div
                        class="flex flex-wrap items-center justify-between gap-3 mb-4 pb-3 border-b border-kelabu-5 dark:border-serumpun-middark">
                        <div class="flex items-center gap-3">
                            <!-- Slot Bendera Indonesia (Rasio 4:3) -> public/images/flags/countries/indonesia.svg -->
                            <span
                                class="w-8 flag-ratio-4-3 rounded-[3px] overflow-hidden ring-1 ring-black/15 dark:ring-white/20 shrink-0 shadow-xs"
                                data-country-flag="id"
                                data-flag-src="{{ asset('images/flags/countries/indonesia.svg') }}"></span>
                            <div>
                                <h3
                                    class="font-bold text-sm sm:text-[15px] text-serumpun-dark dark:text-white leading-tight">
                                    Indonesia
                                </h3>
                                <p class="text-[11px] text-kelabu-3 dark:text-kelabu-4">{{ $indonesiaRegions->count() }} Provinsi</p>
                            </div>
                        </div>
                        <button type="button" data-clear-group="indonesia"
                            class="clear-group-btn text-[11.5px] font-semibold text-kelabu-3 hover:text-serumpun-dark dark:hover:text-serumpun-yellow transition-colors">
                            Hapus pilihan Indonesia
                        </button>
                    </div>
                    <div id="grid-indonesia" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-x-4 gap-y-1.5">
                        @foreach ($indonesiaRegions as $region)
                            <button type="button"
                                data-region="{{ $region->slug }}"
                                aria-pressed="false"
                                class="region-item-btn w-full flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-[13px] font-semibold text-left border border-transparent transition-all text-serumpun-dark dark:text-kelabu-5 hover:bg-kelabu-5/80 dark:hover:bg-serumpun-middark/80"
                            >
                            <span class="truncate">{{ $region->name }}</span>

                            <svg class="region-check w-4 h-4 shrink-0 opacity-0 text-kuning-2 dark:text-serumpun-yellow transition-opacity"
                                viewBox="0 0 20 20"
                                fill="currentColor"
                                aria-hidden="true">
                                <path fill-rule="evenodd"
                                    d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z"
                                    clip-rule="evenodd" />
                            </svg>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Panel 2: MALAYSIA (13 Negeri & 3 Wilayah Persekutuan) -->
                <div id="tab-panel-malaysia" role="tabpanel" class="region-tab-panel hidden">
                    <div
                        class="flex flex-wrap items-center justify-between gap-3 mb-4 pb-3 border-b border-kelabu-5 dark:border-serumpun-middark">
                        <div class="flex items-center gap-3">
                            <!-- Slot Bendera Malaysia (Rasio 4:3) -> public/images/flags/countries/malaysia.svg -->
                            <span
                                class="w-8 flag-ratio-4-3 rounded-[3px] overflow-hidden ring-1 ring-black/15 dark:ring-white/20 shrink-0 shadow-xs"
                                data-country-flag="my"
                                data-flag-src="{{ asset('images/flags/countries/malaysia.svg') }}"></span>
                            <div>
                                <h3
                                    class="font-bold text-sm sm:text-[15px] text-serumpun-dark dark:text-white leading-tight">
                                    Malaysia
                                </h3>
                                <p class="text-[11px] text-kelabu-3 dark:text-kelabu-4">
                                    {{ $malaysiaStates->count() }} Negeri &amp; {{ $malaysiaFederalTerritories->count() }} Wilayah Persekutuan
                                </p>
                            </div>
                        </div>
                        <button type="button" data-clear-group="malaysia"
                            class="clear-group-btn text-[11.5px] font-semibold text-kelabu-3 hover:text-serumpun-dark dark:hover:text-serumpun-yellow transition-colors">
                            Hapus pilihan Malaysia
                        </button>
                    </div>

                    <!-- Sub-kelompok: Negeri -->
                    <p
                        class="text-[11px] font-bold uppercase tracking-[0.14em] text-kelabu-3 dark:text-kelabu-4 mb-2.5">
                        Negeri (13)
                    </p>
                    <div id="grid-malaysia-states"
                        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-4 gap-y-2 mb-6">
                        @foreach ($malaysiaStates as $region)
                            <button
                                type="button"
                                data-region="{{ $region->slug }}"
                                aria-pressed="false"
                                class="region-item-btn w-full flex items-center justify-between gap-3 px-4 py-3 rounded-xl text-left border border-transparent transition-all text-serumpun-dark dark:text-kelabu-5 hover:bg-kelabu-5/80 dark:hover:bg-serumpun-middark/80"
                            >
                                <span class="flex items-center gap-3 min-w-0">
                                    @if ($region->flag_path)
                                        <img
                                            src="{{ asset($region->flag_path) }}"
                                            alt=""
                                            class="w-15 aspect-[2/1] object-cover drop-shadow-[5_5px_5px_rgba(0,0,0,0.40)] rounded-sm shrink-0"
                                            loading="lazy"
                                        >
                                    @endif
                                    <span class="truncate">{{ $region->name }}</span>
                                </span>
                                <svg class="region-check w-4 h-4 shrink-0 opacity-0 text-kuning-2 dark:text-serumpun-yellow transition-opacity"
                                    viewBox="0 0 20 20"
                                    fill="currentColor"
                                    aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                        @endforeach
                    </div>

                    <!-- Sub-kelompok: Wilayah Persekutuan -->
                    <p
                        class="text-[11px] font-bold uppercase tracking-[0.14em] text-kelabu-3 dark:text-kelabu-4 mb-2.5">
                        Wilayah Persekutuan (3)
                    </p>
                    <div id="grid-malaysia-ft"
                        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-4 gap-y-2">

                        @foreach ($malaysiaFederalTerritories as $region)
                            <button
                                type="button"
                                data-region="{{ $region->slug }}"
                                aria-pressed="false"
                                class="region-item-btn w-full flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-[13px] font-semibold text-left border border-transparent transition-all text-serumpun-dark dark:text-kelabu-5 hover:bg-kelabu-5/80 dark:hover:bg-serumpun-middark/80"
                            >
                                <span class="flex items-center gap-3 min-w-0">
                                    @if ($region->flag_path)
                                        <img
                                            src="{{ asset($region->flag_path) }}"
                                            alt=""
                                            class="w-15 aspect-[2/1] object-cover drop-shadow-[5_5px_5px_rgba(0,0,0,0.40)] rounded-sm shrink-0"
                                            loading="lazy"
                                        >
                                    @endif
                                    <span class="truncate">{{ $region->name }}</span>
                                </span>

                                <svg class="region-check w-4 h-4 shrink-0 opacity-0 text-kuning-2 dark:text-serumpun-yellow transition-opacity"
                                    viewBox="0 0 20 20"
                                    fill="currentColor"
                                    aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                        @endforeach

                    </div>

                    <!-- Petunjuk Slot SVG 4:3 untuk pengembang -->
                    <div
                        class="mt-5 px-3.5 py-2.5 rounded-xl bg-kelabu-5/65 dark:bg-serumpun-dark/70 border border-dashed border-kelabu-4/70 dark:border-serumpun-middark text-[11.5px] text-kelabu-2 dark:text-kelabu-4 flex items-start gap-2">
                        <svg class="w-4 h-4 shrink-0 mt-0.5 text-kuning-2 dark:text-serumpun-yellow"
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" y1="16" x2="12" y2="12" />
                            <line x1="12" y1="8" x2="12.01" y2="8" />
                        </svg>
                        <span>
                            Setiap kotak berbingkai putus-putus adalah <strong>slot bendera SVG rasio 4:3</strong> yang
                            siap diganti langsung dengan file SVG Anda di <code
                                class="px-1 py-0.5 rounded bg-white dark:bg-serumpun-middark text-[10.5px]">public/images/flags/regions/</code>
                            (lihat atribut <code
                                class="px-1 py-0.5 rounded bg-white dark:bg-serumpun-middark text-[10.5px]">data-flag-src</code>
                            pada tiap elemen).
                        </span>
                    </div>
                </div>

                <!-- Panel 3: LAINNYA (Brunei, Singapura, Thailand Selatan, Timor-Leste) -->
                <div id="tab-panel-lainnya" role="tabpanel" class="region-tab-panel hidden">
                    <div
                        class="flex flex-wrap items-center justify-between gap-3 mb-4 pb-3 border-b border-kelabu-5 dark:border-serumpun-middark">
                        <div>
                            <h3
                                class="font-bold text-sm sm:text-[15px] text-serumpun-dark dark:text-white leading-tight">
                                Kawasan Serumpun Lainnya
                            </h3>
                            <p class="text-[11px] text-kelabu-3 dark:text-kelabu-4">Brunei Darussalam, Singapura,
                                Thailand Selatan,
                                dan Timor-Leste</p>
                        </div>
                        <button type="button" data-clear-group="lainnya"
                            class="clear-group-btn text-[11.5px] font-semibold text-kelabu-3 hover:text-serumpun-dark dark:hover:text-serumpun-yellow transition-colors">
                            Hapus pilihan
                        </button>
                    </div>
                    <div id="grid-lainnya" class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">

                        @foreach ($otherRegions as $region)
                            <button
                                type="button"
                                data-region="{{ $region->slug }}"
                                aria-pressed="false"
                                class="region-item-btn w-full flex items-center justify-between gap-3 px-4 py-3 rounded-xl text-left border border-transparent transition-all text-serumpun-dark dark:text-kelabu-5 hover:bg-kelabu-5/80 dark:hover:bg-serumpun-middark/80"
                            >
                                <span class="flex items-center gap-3 min-w-0">
                                    @if ($region->flag_path)
                                        <img
                                            src="{{ asset($region->flag_path) }}"
                                            alt=""
                                            class="w-9 aspect-[4/3] object-cover rounded-sm ring-1 ring-black/15 shrink-0"
                                            loading="lazy"
                                        >
                                    @endif

                                    <span class="font-semibold text-[13px] truncate">
                                        {{ $region->name }}
                                    </span>
                                </span>

                                <svg class="region-check w-4 h-4 shrink-0 opacity-0 text-kuning-2 dark:text-serumpun-yellow transition-opacity"
                                    viewBox="0 0 20 20"
                                    fill="currentColor"
                                    aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>
                        @endforeach

                    </div>
                </div>
            </div>

            <!-- Footer Modal: Ringkasan Multi-Pilihan + Reset + Terapkan -->
            <div
                class="px-5 sm:px-8 py-4 border-t border-kelabu-5 dark:border-serumpun-middark bg-kelabu-5/40 dark:bg-[#19212a] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-2 min-w-0">
                    <span id="modal-selection-summary"
                        class="text-xs sm:text-[13px] font-medium text-kelabu-2 dark:text-kelabu-4 truncate">
                        Belum ada daerah dipilih (menampilkan seluruh wilayah).
                    </span>
                </div>
                <div class="flex items-center justify-end gap-2.5 shrink-0">
                    <button type="button" id="region-modal-reset-btn"
                        class="px-4 py-2 rounded-lg text-xs sm:text-[13px] font-bold text-kelabu-2 dark:text-kelabu-4 hover:text-serumpun-dark dark:hover:text-white hover:bg-kelabu-5 dark:hover:bg-serumpun-middark transition-colors">
                        Reset
                    </button>
                    <button type="button" id="region-modal-apply-btn"
                        class="px-5 py-2 rounded-lg text-xs sm:text-[13px] font-bold bg-serumpun-dark text-white hover:bg-serumpun-middark dark:bg-serumpun-yellow dark:text-serumpun-dark dark:hover:bg-kuning-4 shadow-sm transition-colors">
                        Terapkan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
