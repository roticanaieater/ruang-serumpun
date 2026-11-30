// resources/js/sections/home/budaya.js
import { svgFileCache, injectExternalSvg } from '../../utils/svg-loader.js';
import { injectExternalSvg } from '../../utils/svg-loader.js';

const budayaPatternSymbols = [
    '/images/symbols/nias.svg',
    '/images/symbols/aceh.svg',
    '/images/symbols/iban.svg',
    '/images/symbols/osing.svg',
    '/images/symbols/sunda.svg',
    '/images/symbols/batak.svg',
    '/images/symbols/lampung.svg',
    '/images/symbols/makassar.svg',
    '/images/symbols/bone.svg',
    '/images/symbols/sentani.svg',
    '/images/symbols/minang.svg',
    '/images/symbols/keris_melayu.svg',
    '/images/symbols/bali.svg',
    '/images/symbols/betawi.svg',
    '/images/symbols/cirebon.svg',
    '/images/symbols/dayak_kalbar.svg',
    '/images/symbols/dayak_kaltim.svg',
    '/images/symbols/gorontalo.svg',
    '/images/symbols/jawa.svg',
    '/images/symbols/karo.svg',
    '/images/symbols/keris_jawa.svg',
];

const daftarBudayaWarisan = [
    {
        id: 'keris',
        slug: 'keris',
        judul: 'Keris',
        cardBg: 'var(--color-kuning-1)',
        accentBorder: 'color-mix(in srgb, var(--color-serumpun-yellow) 32%, transparent)',
        silhouetteColor: 'var(--color-serumpun-yellow)',
        fotoEditorial: 'https://ik.imagekit.io/ibnamril/keris-jawa.webp',
        fotoAlt: 'Busana Adat Nusantara dengan Keris',
        bendera: [
            { nama: 'Malaysia', url: '/images/flags/countries/malaysia.svg' },
            { nama: 'Indonesia', url: '/images/flags/countries/indonesia.svg' },
            { nama: 'Brunei', url: '/images/flags/countries/brunei.svg' },
            { nama: 'Singapura', url: '/images/flags/countries/singapor.svg' },
            { nama: 'Patani', url: '/images/flags/countries/patani.svg' },
        ],
        suku: ['Bali', 'Bugis', 'Banjar', 'Jawa', 'Madura', 'Melayu', 'Minangkabau', 'Sasak'],
        deskripsi:
            'Senjata tikam berluk asimetris dengan pamor tempaan logam yang menjadi lambang kehormatan, kedaulatan, dan jati diri kesatria di seluruh dunia Melayu-Nusantara sejak era klasik.',
        displayUrl: '/images/icons/culture/keris.svg',
        silhouetteUrl: '/images/icons/history/keris_melayu.svg',
        wilayahMenyala: ['semenanjung', 'sumatra', 'jawa', 'nusa-tenggara', 'borneo', 'sulawesi'],
    },
    {
        id: 'songket',
        slug: 'songket',
        judul: 'Songket',
        cardBg: 'var(--color-hijau-1)',
        accentBorder: 'color-mix(in srgb, var(--color-hijau-4) 35%, transparent)',
        silhouetteColor: 'var(--color-hijau-4)',
        fotoEditorial: 'https://ik.imagekit.io/ibnamril/songket-melayu.webp',
        fotoAlt: 'Kain Tenun Songket Benang Emas',
        bendera: [
            { nama: 'Malaysia', url: '/images/flags/countries/malaysia.svg' },
            { nama: 'Indonesia', url: '/images/flags/countries/indonesia.svg' },
            { nama: 'Brunei', url: '/images/flags/countries/brunei.svg' },
            { nama: 'Singapura', url: '/images/flags/countries/singapor.svg' },
            { nama: 'Patani', url: '/images/flags/countries/patani.svg' },
        ],
        suku: ['Melayu', 'Minangkabau', 'Aceh'],
        deskripsi:
            'Kain tenun mewah warisan istana pesisir yang ditenun menggunakan benang emas dan perak dengan ragam hias pucuk rebung, bunga tanjung, serta tampuk manggis.',
        displayUrl: '/images/icons/culture/songket.svg',
        silhouetteUrl: '/images/icons/history/songket.svg',
        wilayahMenyala: ['semenanjung', 'sumatra', 'borneo'],
    },
    {
        id: 'wayang-kulit',
        slug: 'wayang-kulit',
        judul: 'Wayang Kulit',
        cardBg: 'var(--color-biru-1)',
        accentBorder: 'color-mix(in srgb, var(--color-biru-5) 35%, transparent)',
        silhouetteColor: 'var(--color-biru-5)',
        fotoEditorial:
            'https://thumb.wikimedia.org/wikipedia/commons/thumb/f/f5/Bercerita_dengan_Wayang.jpg/960px-Bercerita_dengan_Wayang.jpg?utm_source=commons.wikimedia.org&utm_campaign=index&utm_content=thumbnail&_=20180928034919',
        fotoAlt: 'Pertunjukan Bayang Wayang Kulit Nusantara',
        bendera: [
            { nama: 'Indonesia', url: '/images/flags/countries/indonesia.svg' },
            { nama: 'Malaysia', url: '/images/flags/countries/malaysia.svg' },
            { nama: 'Singapura', url: '/images/flags/countries/patani.svg' },
        ],
        suku: ['Jawa', 'Bali', 'Melayu', 'Banjar'],
        deskripsi:
            'Seni teater bayang-bayang bernilai falsafah tinggi yang memadukan seni tatahan kulit, gamelan, dan hikayat kepahlawanan dari Jawa, Bali, hingga pesisir Kelantan.',
        displayUrl: 'https://ik.imagekit.io/ibnamril/wayang-kulit-info?updatedAt=1796005761394',
        silhouetteUrl: '/images/silhouettes/culture/wayang-kulit.svg',
        wilayahMenyala: ['jawa', 'sumatra', 'semenanjung', 'borneo', 'nusa-tenggara'],
    },
];

let activeBudayaIndex = 0;

async function buildMultiSymbolPatternMask(tileLayer, symbolUrls = []) {
    if (!tileLayer || !symbolUrls.length) return;

    const parser = new DOMParser();
    const loadedInners = [];

    await Promise.all(
        symbolUrls.map(async (url) => {
            try {
                let svgText = svgFileCache.get(url);
                if (!svgText) {
                    const res = await fetch(url);
                    if (!res.ok) return;
                    svgText = await res.text();
                    svgFileCache.set(url, svgText);
                }

                const doc = parser.parseFromString(svgText, 'image/svg+xml');
                const svgEl = doc.querySelector('svg');
                if (!svgEl) return;

                svgEl.querySelectorAll('path, rect, circle, ellipse, polygon, polyline').forEach((shape) => {
                    const fillAttr = shape.getAttribute('fill');
                    const strokeAttr = shape.getAttribute('stroke');
                    if (fillAttr !== 'none') shape.setAttribute('fill', '#000000');
                    if (strokeAttr && strokeAttr !== 'none') shape.setAttribute('stroke', '#000000');
                });

                loadedInners.push(svgEl.innerHTML);
            } catch (_) {}
        })
    );

    if (!loadedInners.length) return;

    const shuffleIndices = (arr) => {
        const copy = [...arr];
        for (let i = copy.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [copy[i], copy[j]] = [copy[j], copy[i]];
        }
        return copy;
    };

    const cellSize = 120;
    const iconScale = 0.62;
    const iconOffset = (cellSize * (1 - iconScale)) / 2;

    const cols = loadedInners.length;
    const rows = 6;
    const totalWidth = cols * cellSize;
    const totalHeight = rows * cellSize;

    const baseIndices = Array.from({ length: cols }, (_, i) => i);
    const tilesMarkup = [];
    let prevRowIndices = [];

    for (let row = 0; row < rows; row++) {
        let rowIndices = shuffleIndices(baseIndices);

        if (cols > 2 && prevRowIndices.length) {
            let attempts = 0;
            while (attempts < 10 && rowIndices.some((val, colIdx) => val === prevRowIndices[colIdx])) {
                rowIndices = shuffleIndices(baseIndices);
                attempts++;
            }
        }
        prevRowIndices = rowIndices;

        const isOddRow = row % 2 === 1;
        const xShift = isOddRow ? cellSize / 2 : 0;
        const yPos = row * cellSize + iconOffset;

        for (let col = 0; col < cols; col++) {
            const symbolMarkup = loadedInners[rowIndices[col]];
            const xPos = col * cellSize + xShift + iconOffset;

            tilesMarkup.push(
                `<g transform="translate(${xPos.toFixed(1)}, ${yPos.toFixed(1)}) scale(${iconScale})">${symbolMarkup}</g>`
            );

            if (isOddRow && col === cols - 1) {
                const wrapX = xPos - totalWidth;
                tilesMarkup.push(
                    `<g transform="translate(${wrapX.toFixed(1)}, ${yPos.toFixed(1)}) scale(${iconScale})">${symbolMarkup}</g>`
                );
            }
        }
    }

    const compositeSvg = `<svg xmlns="http://www.w3.org/2000/svg" width="${totalWidth}" height="${totalHeight}" viewBox="0 0 ${totalWidth} ${totalHeight}">${tilesMarkup.join('')}</svg>`;
    const encodedSvg = encodeURIComponent(compositeSvg).replace(/'/g, '%27').replace(/"/g, '%22');

    document.documentElement.style.setProperty('--budaya-tile-width', `${totalWidth}px`);
    document.documentElement.style.setProperty('--budaya-tile-height', `${totalHeight}px`);
    document.documentElement.style.setProperty('--budaya-anim-duration', `${cols * 6}s`);

    const maskUrl = `url("data:image/svg+xml,${encodedSvg}")`;
    tileLayer.style.webkitMaskImage = maskUrl;
    tileLayer.style.maskImage = maskUrl;
}

function normalizeRegionKey(rawKey) {
    return (rawKey || '')
        .toString()
        .trim()
        .toLowerCase()
        .replace(/[\s_]+/g, '-');
}

async function injectBudayaMinimapSvg(containerEl, url, activeRegions = []) {
    if (!containerEl || !url) return;

    const normalizedActive = activeRegions.map(normalizeRegionKey);

    try {
        let svgText = svgFileCache.get(url);
        if (!svgText) {
            const response = await fetch(url);
            if (!response.ok) throw new Error(`Gagal memuat minimap: ${url}`);
            svgText = await response.text();
            svgFileCache.set(url, svgText);
        }

        containerEl.innerHTML = svgText;
        const svgEl = containerEl.querySelector('svg');
        if (svgEl) {
            svgEl.removeAttribute('width');
            svgEl.removeAttribute('height');
            svgEl.setAttribute(
                'class',
                'w-full h-auto max-w-[300px] sm:max-w-[330px] drop-shadow-md select-none text-white'
            );

            const regionNodes = svgEl.querySelectorAll('[data-region], path[id], g[id]');
            regionNodes.forEach((node) => {
                const rawId = node.getAttribute('data-region') || node.id || '';
                const key = normalizeRegionKey(rawId);

                if (!key || key.startsWith('layer-') || key === 'svg') return;

                node.setAttribute('data-region', key);
                node.removeAttribute('id');

                const isLit = normalizedActive.includes(key);
                node.style.fill = 'currentColor';
                node.style.opacity = isLit ? '1' : '0.25';
                node.style.transition = 'opacity 0.35s ease';

                node.querySelectorAll('path').forEach((childPath) => {
                    childPath.style.fill = 'currentColor';
                });
            });
        }
    } catch (err) {
        containerEl.innerHTML = `
            <div class="w-full h-24 rounded-xl border border-dashed border-white/30 flex items-center justify-center text-white/50 text-[10px] font-mono">
                Minimap Nusantara
            </div>
        `;
    }
}

export function initBudayaSection() {
    const sectionEl = document.getElementById('budaya');
    const tileLayer = document.getElementById('budayaTileLayer');
    const track = document.getElementById('budaya-carousel-track');

    if (!sectionEl || !track) return;

    if (tileLayer) {
        buildMultiSymbolPatternMask(tileLayer, budayaPatternSymbols);
    }

    const minimapUrl = sectionEl.dataset.minimapUrl || '/images/minimaps/nusantara-minimap.svg';

    track.innerHTML = daftarBudayaWarisan
        .map((item, idx) => {
            const isActive = idx === activeBudayaIndex;

            const flagsHtml = item.bendera
                .map(
                    (b) => `
                        <img
                            src="${b.url}"
                            alt="Bendera ${b.nama}"
                            title="${b.nama}"
                            loading="lazy"
                            class="w-10 h-[30px] object-fill rounded-lg shadow-sm border border-white/25 shrink-0 bg-serumpun-dark/40"
                        >
                    `
                )
                .join('');

            const sukuBadgesHtml = item.suku
                .map(
                    (s) => `
                        <span class="px-2.5 py-1 rounded-md bg-white text-serumpun-dark font-extrabold text-[11px] sm:text-xs shadow-xs tracking-tight">
                            ${s}
                        </span>
                    `
                )
                .join('');

            return `
                <article
                    id="budaya-card-${idx}"
                    data-active="${isActive}"
                    onclick="handleBudayaCardClick(event, ${idx})"
                    style="background-color: ${item.cardBg}; border-color: ${item.accentBorder};"
                    class="budaya-slide-card relative w-[88vw] sm:w-[82vw] md:w-[78vw] max-w-[1060px] rounded-[26px] sm:rounded-[32px] overflow-hidden border shadow-2xl text-white grid grid-cols-1 lg:grid-cols-12 min-h-[410px] lg:min-h-[445px]"
                >
                    <div
                        id="budaya-silhouette-${idx}"
                        style="color: ${item.silhouetteColor};"
                        class="pointer-events-none select-none absolute left-0 lg:left-[22%] -bottom-10 w-64 h-64 sm:w-80 sm:h-80 opacity-[0.11] z-0"
                        aria-hidden="true"
                    ></div>

                    <div class="relative lg:col-span-3 h-52 sm:h-64 lg:h-auto overflow-hidden bg-serumpun-dark/50 z-10">
                        <img
                            src="${item.fotoEditorial}"
                            alt="${item.fotoAlt}"
                            class="w-full h-full object-cover object-center transition-transform duration-700 hover:scale-105"
                        >
                        <div class="hidden lg:block absolute inset-y-0 right-0 w-10" style="background: linear-gradient(90deg, transparent, ${item.cardBg});"></div>
                        <div class="lg:hidden absolute inset-x-0 bottom-0 h-12" style="background: linear-gradient(180deg, transparent, ${item.cardBg});"></div>
                    </div>

                    <div class="relative lg:col-span-5 p-6 sm:p-8 lg:py-9 lg:px-7 flex flex-col justify-between z-10">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 mb-4">
                                ${flagsHtml}
                            </div>

                            <h3 class="font-sans font-black text-3xl sm:text-4xl lg:text-[44px] tracking-tight text-white leading-none">
                                ${item.judul}
                            </h3>

                            <div class="mt-4 flex flex-wrap items-center gap-1.5 sm:gap-2">
                                ${sukuBadgesHtml}
                            </div>

                            <p class="mt-4 text-xs sm:text-[13.5px] text-white/90 leading-relaxed font-normal">
                                ${item.deskripsi}
                            </p>
                        </div>

                        <div class="mt-6 pt-1">
                            <a
                                href="/budaya/${item.slug}"
                                class="group/bcta inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-white hover:bg-serumpun-yellow text-serumpun-dark font-extrabold text-xs sm:text-[13px] tracking-wide shadow-lg transition-all duration-200 hover:-translate-y-0.5 active:scale-95"
                            >
                                <span>Baca selengkapnya</span>
                                <i class="fa-solid fa-arrow-right text-[11px] transition-transform duration-200 group-hover/bcta:translate-x-1"></i>
                            </a>
                        </div>
                    </div>

                    <div class="relative lg:col-span-4 px-6 pb-6 pt-3 lg:px-6 lg:py-6 flex flex-col items-center justify-between gap-3 border-t lg:border-t-0 lg:border-l border-white/10 z-10">
                        <div class="flex-1 w-full flex items-start justify-center">
                            <img
                                src="${item.displayUrl}"
                                alt="Ilustrasi ${item.judul}"
                                loading="lazy"
                                class="w-full h-44 sm:h-48 lg:h-[205px] max-w-[290px] object-contain drop-shadow-[0_14px_22px_rgba(0,0,0,0.45)] select-none"
                            >
                        </div>

                        <div class="w-full shrink-0 flex flex-col items-center">
                            <div id="budaya-minimap-${idx}" class="w-full flex justify-center"></div>
                        </div>
                    </div>
                </article>
            `;
        })
        .join('');

    daftarBudayaWarisan.forEach((item, idx) => {
        const silBox = document.getElementById(`budaya-silhouette-${idx}`);
        const dispBox = document.getElementById(`budaya-display-${idx}`);
        const mapBox = document.getElementById(`budaya-minimap-${idx}`);

        injectExternalSvg(silBox, item.silhouetteUrl, 'w-full h-full');
        injectExternalSvg(
            dispBox,
            item.displayUrl,
            'w-44 h-40 sm:w-52 sm:h-44 drop-shadow-[0_14px_22px_rgba(0,0,0,0.45)]'
        );
        injectBudayaMinimapSvg(mapBox, minimapUrl, item.wilayahMenyala);
    });

    renderBudayaDots();
    initBudayaGestures();
    positionBudayaCarousel();
}

function renderBudayaDots() {
    const dotsContainer = document.getElementById('budaya-dots-container');
    if (!dotsContainer) return;

    dotsContainer.innerHTML =
        daftarBudayaWarisan
            .map((item, idx) => {
                const isActive = idx === activeBudayaIndex;
                return `
                    <button
                        type="button"
                        onclick="goToBudayaCard(${idx})"
                        aria-label="Lihat warisan budaya ${item.judul}"
                        class="h-2.5 rounded-full transition-all duration-300 cursor-pointer ${
                            isActive
                                ? 'w-8 bg-serumpun-dark dark:bg-serumpun-yellow'
                                : 'w-2.5 bg-kelabu-4 dark:bg-kelabu-2 hover:bg-kelabu-3'
                        }"
                    ></button>
                `;
            })
            .join('') +
        `
            <span class="ml-1.5 pl-2.5 border-l border-kelabu-4/60 dark:border-kelabu-2/60 text-[11px] font-mono font-bold text-kelabu-2 dark:text-kelabu-4">
                ${String(activeBudayaIndex + 1).padStart(2, '0')} / ${String(daftarBudayaWarisan.length).padStart(2, '0')}
            </span>
        `;
}

export function positionBudayaCarousel() {
    const viewport = document.getElementById('budaya-carousel-viewport');
    const track = document.getElementById('budaya-carousel-track');
    const activeCard = document.getElementById(`budaya-card-${activeBudayaIndex}`);
    if (!viewport || !track || !activeCard) return;

    const viewportWidth = viewport.offsetWidth;
    const cardWidth = activeCard.offsetWidth;
    const cardOffsetLeft = activeCard.offsetLeft;

    const translateX = viewportWidth / 2 - (cardOffsetLeft + cardWidth / 2);
    track.style.transform = `translate3d(${translateX}px, 0, 0)`;
}

function goToBudayaCard(index) {
    const total = daftarBudayaWarisan.length;
    activeBudayaIndex = (index + total) % total;

    daftarBudayaWarisan.forEach((_, idx) => {
        const card = document.getElementById(`budaya-card-${idx}`);
        if (card) card.dataset.active = idx === activeBudayaIndex ? 'true' : 'false';
    });

    renderBudayaDots();
    positionBudayaCarousel();
}

function nextBudayaCard() {
    goToBudayaCard(activeBudayaIndex + 1);
}

function prevBudayaCard() {
    goToBudayaCard(activeBudayaIndex - 1);
}

function handleBudayaCardClick(event, idx) {
    if (idx !== activeBudayaIndex) {
        event.preventDefault();
        goToBudayaCard(idx);
    }
}

function initBudayaGestures() {
    const viewport = document.getElementById('budaya-carousel-viewport');
    if (!viewport || viewport.dataset.gesturesBound === 'true') return;
    viewport.dataset.gesturesBound = 'true';

    let touchStartX = 0;
    viewport.addEventListener(
        'touchstart',
        (e) => {
            touchStartX = e.changedTouches[0].screenX;
        },
        { passive: true }
    );

    viewport.addEventListener(
        'touchend',
        (e) => {
            const touchEndX = e.changedTouches[0].screenX;
            const diff = touchStartX - touchEndX;
            if (Math.abs(diff) > 45) {
                if (diff > 0) nextBudayaCard();
                else prevBudayaCard();
            }
        },
        { passive: true }
    );
}

window.initBudayaSection = initBudayaSection;
window.goToBudayaCard = goToBudayaCard;
window.nextBudayaCard = nextBudayaCard;
window.prevBudayaCard = prevBudayaCard;
window.handleBudayaCardClick = handleBudayaCardClick;