// resources/js/sections/home/mari-bergabung.js
import { LANDSCAPE_ASSETS, TRIBE_CHARACTER_ASSETS } from '../../assets/media-assets.js';

const TRIBE_CARDS = [
      {
        id: 'melayu',
        name: 'Melayu',
        region: 'Selat Melaka & Sumatra',
        boxBgClass: 'bg-biru-1', // #0000b0
        boxHeight: 'h-[268px] sm:h-[296px]',
        // Sementara memakai foto uji Rumah Gadang; silakan ganti dengan foto Rumah Limas/Panggung Melayu
        rumahAdatImgUrl: rumahGadangSatu,
        rumahAdatPosition: 'object-center',
        imgUrl: 'https://ik.imagekit.io/ibnamril/melayu-wave.png',
        shotType: 'full-body',
        scale: 1.6,
        offsetX: -4,
        offsetY: 200,
        isPlaceholder: false,
      },
      {
        id: 'iban',
        name: 'Iban',
        region: 'Borneo / Kalimantan',
        boxBgClass: 'bg-kuning-2', // #a16300
        boxHeight: 'h-[214px] sm:h-[236px]',
        // Sementara memakai foto uji; silakan ganti dengan foto Rumah Panjang (Panjai) Iban
        rumahAdatImgUrl: kuching,
        rumahAdatPosition: 'object-center',
        imgUrl: 'https://ik.imagekit.io/ibnamril/iban-wave.png',
        shotType: 'half-body',
        scale: 1.3,
        offsetX: 0,
        offsetY: 50,
        isPlaceholder: false,
      },
      {
        id: 'minang',
        name: 'Minangkabau',
        region: 'Sumatra Barat',
        boxBgClass: 'bg-merah-1', // #800100
        boxHeight: 'h-[234px] sm:h-[258px]',
        // Link foto Rumah Gadang Minangkabau yang Anda berikan
        rumahAdatImgUrl: rumahGadangSatu,
        rumahAdatPosition: 'object-center',
        imgUrl: 'https://ik.imagekit.io/ibnamril/minang-wave.png',
        shotType: 'full-body',
        scale: 1.7,
        offsetX: 0,
        offsetY: 260,
        isPlaceholder: false,
      },
      {
        id: 'jawa',
        name: 'Jawa',
        region: 'Jawa Tengah & Yogyakarta',
        boxBgClass: 'bg-kuning-1', // #6f4200
        boxHeight: 'h-[256px] sm:h-[282px]',
        // Sementara memakai foto uji; silakan ganti dengan foto Rumah Joglo Jawa
        rumahAdatImgUrl: prambanan,
        rumahAdatPosition: 'object-center',
        imgUrl: 'https://ik.imagekit.io/ibnamril/jawa-wave.png',
        shotType: 'half-body',
        scale: 1,
        offsetX: 0,
        offsetY: 0,
        isPlaceholder: false,
      },
      {
        id: 'kadazan',
        name: 'Kadazan-Dusun',
        region: 'Sabah',
        boxBgClass: 'bg-toska-1', // #6f4200
        boxHeight: 'h-[214px] sm:h-[236px]',
        // Sementara memakai foto uji; silakan ganti dengan foto Rumah Joglo Jawa
        rumahAdatImgUrl: gunungKinabaluSatu,
        rumahAdatPosition: 'object-center',
        imgUrl: 'https://ik.imagekit.io/ibnamril/kadazan-wave.png',
        shotType: 'full-body',
        scale: 1.5,
        offsetX: 0,
        offsetY: 210,
        isPlaceholder: false,
      },
      {
        id: 'angkola',
        name: 'Angkola',
        region: 'Sumatera Utara',
        boxBgClass: 'bg-kelabu-1', // #6f4200
        boxHeight: 'h-[214px] sm:h-[236px]',
        // Sementara memakai foto uji; silakan ganti dengan foto Rumah Joglo Jawa
        rumahAdatImgUrl: rumahGadangSatu,
        rumahAdatPosition: 'object-center',
        imgUrl: 'https://ik.imagekit.io/ibnamril/angkola-wave.png',
        shotType: 'full-body',
        scale: 1.7,
        offsetX: 0,
        offsetY: 220,
        isPlaceholder: false,
      },

      // ========================================================================
      // 4 SLOT SUKU BERIKUTNYA (SIAP ANDA GANTI LINK PNG TOKOH & FOTO RUMAH ADAT)
      // ========================================================================
      {
        id: 'banjar-slot',
        name: 'Banjar',
        region: 'Kalimantan Selatan',
        boxBgClass: 'bg-toska-1', // #004444
        boxHeight: 'h-[230px] sm:h-[252px]',
        rumahAdatImgUrl: rumahGadangSatu,
        rumahAdatPosition: 'object-center',
        imgUrl: 'https://ik.imagekit.io/ibnamril/minang-wave.png',
        shotType: 'full-body',
        scale: 1.45,
        offsetX: 0,
        offsetY: 112,
        isPlaceholder: true,
      },
      {
        id: 'bali-slot',
        name: 'Bali',
        region: 'Pulau Dewata',
        boxBgClass: 'bg-oranye-1', // #7c2500
        boxHeight: 'h-[250px] sm:h-[276px]',
        rumahAdatImgUrl: rumahGadangSatu,
        rumahAdatPosition: 'object-center',
        imgUrl: 'https://ik.imagekit.io/ibnamril/jawa-wave.png',
        shotType: 'half-body',
        scale: 1.14,
        offsetX: 2,
        offsetY: 6,
        isPlaceholder: true,
      },
    ];

    /**
     * Merender satu kartu suku dengan struktur Dual-Layer:
     * 1) Layer Box Belakang: overflow-hidden + rounded-2xl + warna palet etnis + foto rumah adat duotone
     * 2) Layer Figur Depan: clip-path bawah rata 0px, bebas menyembul keluar di atas & samping
     */
    function createTribeCardHTML(tribe, index) {
      const staggerMs = (index % 8) * 95; // Muncul bergelombang secara berurutan

      return `
        <article
          class="relative w-[195px] shrink-0 select-none sm:w-[228px] ${tribe.boxHeight}"
          aria-label="Suku ${tribe.name}"
        >
          <!-- LAPISAN 1: KOTAK WARNA ETNIS & FOTO RUMAH ADAT DUOTONE -->
          <div class="absolute inset-0 overflow-hidden rounded-2xl ${tribe.boxBgClass} shadow-md">
            <!-- Foto Rumah Adat Asli (JPG/PNG) dengan efek Duotone & Opacity Kecil -->
            <img
              src="${tribe.rumahAdatImgUrl}"
              alt="Arsitektur Rumah Adat ${tribe.name}"
              loading="lazy"
              class="rumah-adat-duotone pointer-events-none absolute inset-0 h-full w-full object-cover ${tribe.rumahAdatPosition || 'object-center'}"
              onerror="this.style.display='none'"
            />

            <!-- Vignette halus di bagian bawah kotak agar teks label terbaca jelas -->
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-black/40 to-transparent"></div>
          </div>

          <!-- LAPISAN 2: FIGUR TOKOH SUKU (KELUAR DI ATAS & SAMPING, TERPOTONG RATA DI BAWAH) -->
          <div class="figure-clip-stage pointer-events-none absolute inset-0 z-10 flex items-end justify-center">
            <img
              src="${tribe.imgUrl}"
              alt="Perwakilan Suku ${tribe.name} menyapa"
              loading="lazy"
              style="
                --img-scale: ${tribe.scale};
                --tx: ${tribe.offsetX}px;
                --ty: ${tribe.offsetY}px;
                --stagger-delay: ${staggerMs}ms;
              "
              class="tribe-figure-anim h-[340px] w-auto max-w-none object-contain sm:h-[385px]"
              onerror="this.style.opacity='0'"
            />
          </div>

          <!-- LAPISAN 3: MICRO-LABEL IDENTITAS SUKU DI POJOK BAWAH KARTU -->
          <div class="pointer-events-none absolute inset-x-3 bottom-2.5 z-20 flex items-center justify-between">
            <span class="rounded bg-black/35 px-2 py-0.5 text-[10px] font-bold tracking-[0.14em] text-white/95 uppercase backdrop-blur-[2px]">
              ${tribe.name}
            </span>
            ${
              tribe.isPlaceholder
                ? '<span class="rounded bg-serumpun-yellow/90 px-1.5 py-0.5 text-[9px] font-bold text-serumpun-dark">Slot Aset</span>'
                : ''
            }
          </div>
        </article>
      `;
    }

    // Inisialisasi DOM saat halaman siap
    document.addEventListener('DOMContentLoaded', () => {
      const marqueeTrack = document.getElementById('tribesMarqueeTrack');
      const sectionEl = document.getElementById('mari-bergabung');

      // Gandakan array TRIBE_CARDS (2x) agar infinite marquee berjalan mulus tanpa putus
      const duplicatedTribes = [...TRIBE_CARDS, ...TRIBE_CARDS];
      marqueeTrack.innerHTML = duplicatedTribes
        .map((tribe, idx) => createTribeCardHTML(tribe, idx))
        .join('');

      // IntersectionObserver: tokoh suku tersembunyi di dalam kotak saat di atas,
      // lalu muncul naik ke atas ketika pengunjung scroll masuk ke section ini.
      const observer = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              sectionEl.classList.add('is-revealed');
              observer.unobserve(entry.target);
            }
          });
        },
        {
          threshold: 0.25, // Memicu animasi saat 25% section sudah masuk layar
        }
      );

      observer.observe(sectionEl);

      // Tombol pratinjau untuk mengulang animasi kemunculan tokoh dari dalam kotak
      const replayBtn = document.getElementById('replayAnimBtn');
      replayBtn.addEventListener('click', () => {
        sectionEl.classList.remove('is-revealed');
        sectionEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
        setTimeout(() => {
          sectionEl.classList.add('is-revealed');
        }, 550);
      });
    });