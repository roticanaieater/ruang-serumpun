{{-- resources/views/components/bergabung.blade.php --}}
<section
    id="bergabung"
    class="serumpun-parchment relative overflow-x-clip border-t border-serumpun-dark/10 pt-20 pb-24 sm:pt-24 sm:pb-28"
    aria-labelledby="heading-mari-bergabung"
>
    {{-- Gradien halus atas --}}
    <div class="pointer-events-none absolute inset-x-0 top-0 h-16 bg-gradient-to-b from-white/50 to-transparent"></div>

    {{-- BARIS ATAS: Judul & Deskripsi Ajakan --}}
    <div class="relative z-10 mx-auto max-w-6xl px-6 sm:px-10">
        <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12 lg:gap-12">
            {{-- Kolom Kiri: Judul Besar --}}
            <div class="lg:col-span-5">
                <div class="mb-3 inline-flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-kuning-3"></span>
                    <span class="text-xs font-bold tracking-[0.18em] text-kuning-2 uppercase">
                        Komunitas Lintas Batas
                    </span>
                </div>
                <h2
                    id="heading-mari-bergabung"
                    class="text-4xl font-black leading-[1.06] tracking-tight text-serumpun-dark sm:text-5xl lg:text-[3.5rem]"
                >
                    Mari<br />
                    Bergabung!
                </h2>
            </div>

            {{-- Kolom Kanan: Deskripsi Ajakan & CTA --}}
            <div class="lg:col-span-7 lg:pt-2">
                <p class="max-w-xl text-base leading-relaxed text-serumpun-middark sm:text-[1.05rem]">
                    Berpartisipasilah dalam komunitas serumpun Nusantara yang melangkaui batas negara dan daerah. Menjadi anggota serumpun berarti menjadi
                    <span class="rounded bg-serumpun-yellow/45 px-1.5 py-0.5 font-semibold text-serumpun-dark">duta pengikat tali persaudaraan</span>,
                    melalui saling kenal antara anggota dan mempelajari berbagai sejarah dan budaya satu sama lain lebih dalam!
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-4">
                    <button
                        id="openJoinModalBtn"
                        type="button"
                        class="group inline-flex items-center gap-3 rounded-full bg-serumpun-dark px-8 py-3.5 text-sm font-bold tracking-wide text-white shadow-lg shadow-serumpun-dark/15 transition-all duration-300 hover:-translate-y-0.5 hover:bg-serumpun-middark focus:outline-none focus:ring-4 focus:ring-serumpun-yellow/60 sm:px-10 sm:text-base"
                    >
                        <span>Bergabung sekarang</span>
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-serumpun-yellow text-serumpun-dark transition-transform duration-300 group-hover:translate-x-1">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path
                                    fill-rule="evenodd"
                                    d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                        </span>
                    </button>

                    <span class="text-xs font-medium text-kelabu-2">
                        Gratis &bull; Terbuka untuk seluruh pencinta sejarah &amp; budaya Nusantara
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- BARIS BAWAH: CAROUSEL SUKU-SUKU NUSANTARA --}}
    <div class="relative mt-6 w-full pt-28 sm:pt-36">
        <div class="pointer-events-none absolute inset-y-0 left-0 z-20 w-10 bg-gradient-to-r from-[#f5f2e9] to-transparent sm:w-24"></div>
        <div class="pointer-events-none absolute inset-y-0 right-0 z-20 w-10 bg-gradient-to-l from-[#f5f2e9] to-transparent sm:w-24"></div>

        <div id="tribesMarqueeTrack" class="marquee-track items-end gap-7 px-4 sm:gap-10">
            {{-- Dirender otomatis oleh bergabung.js --}}
        </div>
    </div>
</section>

{{-- MODAL PENDAFTARAN ANGGOTA --}}
<div
    id="joinModal"
    class="fixed inset-0 z-50 hidden items-center justify-center bg-serumpun-dark/70 p-4 backdrop-blur-sm"
    role="dialog"
    aria-modal="true"
    aria-labelledby="modalTitle"
>
    <div class="relative w-full max-w-md rounded-2xl border border-serumpun-middark/20 bg-serumpun-parchment p-6 shadow-2xl sm:p-8">
        <button
            id="closeJoinModalBtn"
            type="button"
            class="absolute top-4 right-4 flex h-9 w-9 items-center justify-center rounded-full bg-serumpun-dark/10 text-serumpun-dark transition hover:bg-serumpun-dark hover:text-white"
            aria-label="Tutup jendela"
        >
            ✕
        </button>

        <span class="inline-block rounded bg-serumpun-yellow px-2.5 py-0.5 text-[11px] font-bold tracking-wider text-serumpun-dark uppercase">
            Keanggotaan Serumpun
        </span>
        <h3 id="modalTitle" class="mt-2 font-serif text-2xl font-bold text-serumpun-dark">
            Jadi Bagian dari Keluarga Serumpun
        </h3>
        <p class="mt-1.5 text-sm text-kelabu-2">
            Isi data singkat di bawah ini untuk terhubung dengan ruang diskusi budaya, sejarah, dan bahasa Nusantara.
        </p>

        <form id="joinForm" class="mt-5 space-y-4">
            @csrf
            <div>
                <label for="memberName" class="block text-xs font-bold tracking-wide text-serumpun-dark uppercase">
                    Nama Panggilan
                </label>
                <input
                    id="memberName"
                    name="name"
                    type="text"
                    required
                    placeholder="Contoh: Raden / Siti / Wayan"
                    class="mt-1.5 w-full rounded-xl border border-kelabu-4/60 bg-white px-4 py-2.5 text-sm text-serumpun-dark focus:border-serumpun-dark focus:outline-none"
                />
            </div>

            <div>
                <label for="memberOrigin" class="block text-xs font-bold tracking-wide text-serumpun-dark uppercase">
                    Asal Daerah / Latar Budaya
                </label>
                <input
                    id="memberOrigin"
                    name="origin"
                    type="text"
                    required
                    placeholder="Contoh: Pontianak / Padang / Johor / Yogyakarta"
                    class="mt-1.5 w-full rounded-xl border border-kelabu-4/60 bg-white px-4 py-2.5 text-sm text-serumpun-dark focus:border-serumpun-dark focus:outline-none"
                />
            </div>

            <div>
                <label for="memberContact" class="block text-xs font-bold tracking-wide text-serumpun-dark uppercase">
                    Email atau Username Instagram
                </label>
                <input
                    id="memberContact"
                    name="contact"
                    type="text"
                    required
                    placeholder="nama@email.com atau @username"
                    class="mt-1.5 w-full rounded-xl border border-kelabu-4/60 bg-white px-4 py-2.5 text-sm text-serumpun-dark focus:border-serumpun-dark focus:outline-none"
                />
            </div>

            <button
                type="submit"
                class="w-full rounded-full bg-serumpun-dark py-3 text-sm font-bold text-serumpun-yellow transition hover:bg-serumpun-middark"
            >
                Kirim Pendaftaran Anggota
            </button>
        </form>

        <div id="joinSuccessBox" class="mt-4 hidden rounded-xl border border-hijau-2/40 bg-hijau-5/50 p-4 text-sm text-serumpun-dark">
            <p class="font-bold text-hijau-1">Salam Serumpun! Pendaftaran diterima.</p>
            <p class="mt-1 text-xs text-serumpun-middark">
                Terima kasih telah bergabung menjadi duta pengikat tali persaudaraan Nusantara.
            </p>
        </div>
    </div>
</div>