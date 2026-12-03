{{-- resources/views/components/bergabung.blade.php --}}
<section
    id="bergabung"
    class="bg-kelabu-5 dark:bg-serumpun-dark relative overflow-x-clip pt-20 pb-24 sm:pt-24 sm:pb-28"
    aria-labelledby="heading-mari-bergabung"
>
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
                    class="text-4xl font-black leading-[1.06] tracking-tight text-serumpun-dark dark:text-white sm:text-5xl lg:text-[3.5rem]"
                >
                    Mari<br />
                    Bergabung!
                </h2>
            </div>

            {{-- Kolom Kanan: Deskripsi Ajakan & CTA --}}
            <div class="lg:col-span-7 lg:pt-2">
                <p class="max-w-xl text-base leading-relaxed text-serumpun-middark dark:text-white sm:text-[1.05rem]">
                    Berpartisipasilah dalam komunitas serumpun Nusantara yang melangkaui batas negara dan daerah. Menjadi anggota serumpun berarti menjadi
                    <span class="rounded bg-serumpun-yellow/45 px-1.5 py-0.5 font-semibold text-serumpun-dark dark:text-white">duta pengikat tali persaudaraan</span>,
                    melalui saling kenal antara anggota dan mempelajari berbagai sejarah dan budaya satu sama lain lebih dalam!
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-4">
                    <a
  href="{{ route('register') }}"
  class="group inline-flex items-center gap-3 rounded-full bg-serumpun-dark dark:bg-serumpun-yellow px-7 py-3.5 text-sm font-bold text-white dark:text-serumpun-dark shadow-lg transition hover:bg-serumpun-middark"
>
  <span>Bergabung sekarang</span>
  <span class="flex h-6 w-6 items-center justify-center rounded-full bg-serumpun-yellow text-serumpun-dark dark:text-serumpun-dark transition-transform group-hover:translate-x-1">
    →
  </span>
</a>

                    <span class="text-xs font-medium text-kelabu-2">
                        Gratis &bull; Terbuka untuk seluruh pencinta sejarah &amp; budaya Nusantara
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- BARIS BAWAH: CAROUSEL SUKU-SUKU NUSANTARA --}}
    <div class="relative mt-6 w-full pt-28 sm:pt-36">
        <div class="pointer-events-none absolute inset-y-0 left-0 z-20 w-10 bg-gradient-to-r from-kelabu-5 to-transparent dark:from-serumpun-dark dark:to-transparent sm:w-24"></div>
        <div class="pointer-events-none absolute inset-y-0 right-0 z-20 w-10 bg-gradient-to-l from-kelabu-5 to-transparent dark:from-serumpun-dark dark:to-transparent sm:w-24"></div>

        <div id="tribesMarqueeTrack" class="marquee-track items-end gap-7 px-4 sm:gap-10">
            {{-- Dirender otomatis oleh bergabung.js --}}
        </div>
    </div>
</section>