// resources/js/sections/home/bergabung.js
import { LANDSCAPE_ASSETS, TRIBE_CHARACTER_ASSETS } from '../../assets/media-assets.js';

const TRIBE_CARDS = [
    {
        id: 'melayu',
        name: 'Melayu',
        region: 'Selat Melaka & Sumatra',
        boxBgClass: 'bg-biru-1',
        boxHeight: 'h-[268px] sm:h-[296px]',
        rumahAdatImgUrl: LANDSCAPE_ASSETS.rumahGadangSatu,
        rumahAdatPosition: 'object-center',
        imgUrl: TRIBE_CHARACTER_ASSETS.melayuWave,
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
        boxBgClass: 'bg-kuning-2',
        boxHeight: 'h-[214px] sm:h-[236px]',
        rumahAdatImgUrl: LANDSCAPE_ASSETS.kuching,
        rumahAdatPosition: 'object-center',
        imgUrl: TRIBE_CHARACTER_ASSETS.ibanWave,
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
        boxBgClass: 'bg-merah-1',
        boxHeight: 'h-[234px] sm:h-[258px]',
        rumahAdatImgUrl: LANDSCAPE_ASSETS.rumahGadangSatu,
        rumahAdatPosition: 'object-center',
        imgUrl: TRIBE_CHARACTER_ASSETS.minangWave,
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
        boxBgClass: 'bg-kuning-1',
        boxHeight: 'h-[256px] sm:h-[282px]',
        rumahAdatImgUrl: LANDSCAPE_ASSETS.prambanan,
        rumahAdatPosition: 'object-center',
        imgUrl: TRIBE_CHARACTER_ASSETS.jawaWave,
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
        boxBgClass: 'bg-toska-1',
        boxHeight: 'h-[214px] sm:h-[236px]',
        rumahAdatImgUrl: LANDSCAPE_ASSETS.gunungKinabaluSatu,
        rumahAdatPosition: 'object-center',
        imgUrl: TRIBE_CHARACTER_ASSETS.kadazanWave,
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
        boxBgClass: 'bg-kelabu-1',
        boxHeight: 'h-[214px] sm:h-[236px]',
        rumahAdatImgUrl: LANDSCAPE_ASSETS.rumahGadangSatu,
        rumahAdatPosition: 'object-center',
        imgUrl: TRIBE_CHARACTER_ASSETS.angkolaWave,
        shotType: 'full-body',
        scale: 1.7,
        offsetX: 0,
        offsetY: 220,
        isPlaceholder: false,
    },
    {
        id: 'banjar-slot',
        name: 'Banjar',
        region: 'Kalimantan Selatan',
        boxBgClass: 'bg-toska-1',
        boxHeight: 'h-[230px] sm:h-[252px]',
        rumahAdatImgUrl: LANDSCAPE_ASSETS.rumahGadangSatu,
        rumahAdatPosition: 'object-center',
        imgUrl: TRIBE_CHARACTER_ASSETS.minangWave,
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
        boxBgClass: 'bg-oranye-1',
        boxHeight: 'h-[250px] sm:h-[276px]',
        rumahAdatImgUrl: LANDSCAPE_ASSETS.rumahGadangSatu,
        rumahAdatPosition: 'object-center',
        imgUrl: TRIBE_CHARACTER_ASSETS.jawaWave,
        shotType: 'half-body',
        scale: 1.14,
        offsetX: 2,
        offsetY: 6,
        isPlaceholder: true,
    },
];

function createTribeCardHTML(tribe, index) {
    const staggerMs = (index % 8) * 95;

    return `
        <article
            class="relative w-[195px] shrink-0 select-none sm:w-[228px] ${tribe.boxHeight}"
            aria-label="Suku ${tribe.name}"
        >
            <div class="absolute inset-0 overflow-hidden rounded-2xl ${tribe.boxBgClass} shadow-md">
                <img
                    src="${tribe.rumahAdatImgUrl}"
                    alt="Arsitektur Rumah Adat ${tribe.name}"
                    loading="lazy"
                    class="rumah-adat-duotone pointer-events-none absolute inset-0 h-full w-full object-cover ${tribe.rumahAdatPosition || 'object-center'}"
                    onerror="this.style.display='none'"
                />
                <div class="pointer-events-none absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-black/40 to-transparent"></div>
            </div>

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

export function initMariBergabung() {
    const marqueeTrack = document.getElementById('tribesMarqueeTrack');
    const sectionEl = document.getElementById('mari-bergabung');

    if (marqueeTrack && sectionEl) {
        const duplicatedTribes = [...TRIBE_CARDS, ...TRIBE_CARDS];
        marqueeTrack.innerHTML = duplicatedTribes
            .map((tribe, idx) => createTribeCardHTML(tribe, idx))
            .join('');

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        sectionEl.classList.add('is-revealed');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.25 }
        );

        observer.observe(sectionEl);

        const replayBtn = document.getElementById('replayAnimBtn');
        if (replayBtn) {
            replayBtn.addEventListener('click', () => {
                sectionEl.classList.remove('is-revealed');
                sectionEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                setTimeout(() => {
                    sectionEl.classList.add('is-revealed');
                }, 550);
            });
        }
    }

    // Logika Modal Pendaftaran Anggota
    const openModalBtn = document.getElementById('openJoinModalBtn');
    const closeModalBtn = document.getElementById('closeJoinModalBtn');
    const joinModal = document.getElementById('joinModal');
    const joinForm = document.getElementById('joinForm');
    const joinSuccessBox = document.getElementById('joinSuccessBox');

    if (openModalBtn && joinModal) {
        openModalBtn.addEventListener('click', () => {
            joinModal.classList.remove('hidden');
            joinModal.classList.add('flex');
        });
    }

    const closeModal = () => {
        if (!joinModal) return;
        joinModal.classList.add('hidden');
        joinModal.classList.remove('flex');
    };

    if (closeModalBtn) closeModalBtn.addEventListener('click', closeModal);
    if (joinModal) {
        joinModal.addEventListener('click', (e) => {
            if (e.target === joinModal) closeModal();
        });
    }

    if (joinForm) {
        joinForm.addEventListener('submit', (e) => {
            e.preventDefault();
            joinForm.classList.add('hidden');
            if (joinSuccessBox) joinSuccessBox.classList.remove('hidden');
        });
    }
}