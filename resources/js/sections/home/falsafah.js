/**
 * ============================================================================
 * SECTION: FALSAFAH BANGSA (resources/js/sections/home/falsafah.js)
 * ============================================================================
 * Memuat ikon penutup kepala adat dari file SVG terpisah di:
 * public/images/icons/headwear/*.svg
 *
 * File SVG yang perlu disiapkan di public/images/icons/headwear/:
 * - tanjak.svg           (sudah tersedia di repo)
 * - kupiah-meukeutop.svg (sudah tersedia di repo)
 * - tingkuluak.svg       (sudah tersedia di repo)
 * - songkok-recca.svg    (tambahkan file SVG-nya)
 * - kopiah-tapis.svg     (tambahkan file SVG-nya)
 * - blangkon.svg         (tambahkan file SVG-nya)
 */

import {
  CULTURE_ASSETS,
  LANDSCAPE_ASSETS,
  TRIBE_CHARACTER_ASSETS,
  CULTURE_CREDITS,
  LANDSCAPE_CREDITS,
} from '../../assets/media-assets.js';


const svgMarkupCache = new Map();

/**
 * Mengambil file SVG eksternal, menormalkan dimensi root <svg> agar selalu pas
 * di dalam wadah (140x140 / w-40 h-40), serta menyimpannya dalam cache memori.
 */
async function fetchNormalizedSvg(url) {
  if (svgMarkupCache.has(url)) {
    return svgMarkupCache.get(url);
  }

  try {
    const response = await fetch(url);
    if (!response.ok) {
      throw new Error(`HTTP ${response.status} saat memuat ${url}`);
    }

    const rawText = await response.text();
    const parser = new DOMParser();
    const doc = parser.parseFromString(rawText, 'image/svg+xml');
    const svgEl = doc.querySelector('svg');

    if (!svgEl || doc.querySelector('parsererror')) {
      throw new Error(`Format SVG tidak valid: ${url}`);
    }

    // Pastikan viewBox selalu ada sebelum menghapus width/height statis
    if (!svgEl.getAttribute('viewBox')) {
      const w = parseFloat(svgEl.getAttribute('width')) || 140;
      const h = parseFloat(svgEl.getAttribute('height')) || 140;
      svgEl.setAttribute('viewBox', `0 0 ${w} ${h}`);
    }

    svgEl.removeAttribute('width');
    svgEl.removeAttribute('height');
    svgEl.setAttribute('fill', 'currentColor');
    svgEl.classList.add('w-full', 'h-full', 'object-contain');

    // Ubah fill/stroke hitam bawaan hasil export Illustrator/Inkscape menjadi currentColor
    const blackHexPattern = /^(#000|#000000|black|rgb\(\s*0\s*,\s*0\s*,\s*0\s*\))$/i;
    svgEl.querySelectorAll('*').forEach((node) => {
      const fillAttr = node.getAttribute('fill');
      if (fillAttr && blackHexPattern.test(fillAttr.trim())) {
        node.setAttribute('fill', 'currentColor');
      }

      const strokeAttr = node.getAttribute('stroke');
      if (strokeAttr && blackHexPattern.test(strokeAttr.trim())) {
        node.setAttribute('stroke', 'currentColor');
      }

      // Tangani jika warna ditulis di dalam atribut style="..."
      if (node.style) {
        if (node.style.fill && blackHexPattern.test(node.style.fill.trim())) {
          node.style.fill = 'currentColor';
        }
        if (node.style.stroke && blackHexPattern.test(node.style.stroke.trim())) {
          node.style.stroke = 'currentColor';
        }
      }
    });

    const serialized = svgEl.outerHTML;
    svgMarkupCache.set(url, serialized);
    return serialized;
  } catch (error) {
    console.warn('[Falsafah] Fallback ke <img> untuk aset SVG:', url, error);
    return null;
  }
}

/**
 * Menyisipkan SVG (hasil cache inline atau fallback <img>) ke dalam container DOM.
 */
async function renderHatAssetInto(containerEl, svgUrl, altText) {
  if (!containerEl) return;

  const cachedMarkup = await fetchNormalizedSvg(svgUrl);
  if (cachedMarkup) {
    containerEl.innerHTML = cachedMarkup;
  } else {
    containerEl.innerHTML = `<img src="${svgUrl}" alt="${altText}" class="w-full h-full object-contain pointer-events-none" loading="lazy" />`;
  }
}

export function initFalsafah() {
  const sectionEl = document.getElementById('section-falsafah');
  const stageEl = document.getElementById('falsafah-stage');

  // Guard: hentikan jika section tidak ada di halaman atau sudah terinisialisasi
  if (!sectionEl || !stageEl || stageEl.dataset.initialized === 'true') {
    return;
  }
  stageEl.dataset.initialized = 'true';

  // Ambil base URL aset dari atribut data Blade asset('images/icons/headwear')
  const headwearBaseUrl = (
    sectionEl.dataset.headwearBase || '/images/icons/headwear'
  ).replace(/\/+$/, '');

  const buildHatUrl = (filename) => `${headwearBaseUrl}/${filename}`;

  /**
   * Data Konten Falsafah Nusantara
   */
  const FALSAFAH_DATA = [
    {
      id: 'melayu',
      entity: 'Melayu',
      hatName: 'Tanjak Melayu',
      hatFile: 'tanjak.svg',
      script: 'تقكن ملايو هيلغ د دنيا سلاڬي برڤڬڠ كڤد اسلام',
      scriptClass: 'font-jawi',
      scriptDir: 'rtl',
      quote: '“Takkan Melayu Hilang di Dunia Selagi Berpegang Kepada Islam”',
      origin: 'Tradisi Kesultanan Melaka',
      shortDesc:
        'Ungkapan yang masyhur dikaitkan dengan Laksamana Hang Tuah ini menegaskan bahwa kelangsungan tamadun dan maruah bangsa Melayu bertumpu pada teguhnya pegangan terhadap nilai keislaman.',
      bgImage: LANDSCAPE_ASSETS.shahAlam,
      bgCredit: LANDSCAPE_CREDITS.shahAlam,
      modalTitle: 'Islam sebagai Teras Jati Diri Kemelayuan',
      essay: [
        'Dalam khazanah persuratan dan ingatan kolektif dunia Melayu, ungkapan ini sering dinisbahkan kepada Laksamana Hang Tuah pada era kegemilangan Kesultanan Melaka. Ia bukan sekadar semboyan heroisme, melainkan kesadaran peradaban.',
        'Sejak Islam berakar kuat di Selat Melaka, sistem hukum adat, bahasa Melayu sebagai lingua franca, hingga estetika kesenian mengalami penyelarasan dengan nilai tauhid. Dari sinilah lahir prinsip "Adat bersendikan hukum, hukum bersendikan Kitabullah".',
      ],
      source: 'Sulalatus Salatin & Hikayat Hang Tuah (Tradisi Lisan Melaka)',
    },
    {
      id: 'aceh',
      entity: 'Aceh',
      hatName: 'Kupiah Meukeutop',
      hatFile: 'kupiah-meukeutop.svg',
      script: 'حكوم دڠن عادة لاڬي ذات دڠن صفة',
      scriptClass: 'font-jawi',
      scriptDir: 'rtl',
      quote: '“Hukôm ngön Adat Lagèe Zat ngön Sifeuët”',
      origin: 'Hadih Maja • Kesultanan Aceh Darussalam',
      shortDesc:
        'Pepatah agung Aceh yang bermakna hukum syariat dan adat istiadat menyatu laksana zat dengan sifatnya—tidak dapat dipisahkan tanpa merusak hakikat keduanya.',
      bgImage: LANDSCAPE_ASSETS.masjidBaiturrahmanDua,
      bgCredit: LANDSCAPE_CREDITS.masjidBaiturrahmanDua,
      modalTitle: 'Kesatuan Syariat dan Adat dalam Hadih Maja Aceh',
      essay: [
        'Dalam tatanan sosial Aceh yang dirumuskan sejak masa Sultan Iskandar Muda melalui Qanun Meukuta Alam, kehidupan bermasyarakat ditopang oleh empat pilar: Hukôm (syariat), Adat, Reusam (kebiasaan sosial), dan Qanun.',
        'Perumpamaan "bagaikan zat dengan sifat" menunjukkan kedalaman filsafat ilmu kalam yang meresap ke dalam budaya rakyat: adat menjadi wujud lahiriah yang membumikan nilai-nilai hukum agama dalam keseharian masyarakat.',
      ],
      source: 'Hadih Maja & Qanun Meukuta Alam Aceh',
    },
    {
      id: 'minangkabau',
      entity: 'Minangkabau',
      hatName: 'Tingkuluak Tanduk',
      hatFile: 'tingkuluak.svg',
      script: 'عادة برسندي شرع، شرع برسندي كتاب الله',
      scriptClass: 'font-jawi',
      scriptDir: 'rtl',
      quote: '“Adat Basandi Syarak, Syarak Basandi Kitabullah”',
      origin: 'Sumpah Satie Bukik Marapalam',
      shortDesc:
        'Konsensus luhur masyarakat Minangkabau bahwa segala aturan adat bersandar pada syariat, sementara syariat berpijak pada Al-Qur’an—dan alam terkembang menjadi guru.',
      bgImage: LANDSCAPE_ASSETS.rumahGadangTiga,
      bgCredit: LANDSCAPE_CREDITS.rumahGadangTiga,
      modalTitle: 'Konsensus Bukik Marapalam & Harmoni Alam-Syarak',
      essay: [
        'Falsafah Adat Basandi Syarak, Syarak Basandi Kitabullah (ABS-SBK) merupakan titik temu bersejarah antara kaum adat dan kaum ulama di Minangkabau yang dikukuhkan dalam Sumpah Satie Bukik Marapalam.',
        'Rumusan ini dilengkapi dengan kelanjutannya: "Syarak mangato, adat mamakai; alam takambang jadi guru"—menjadikan wahyu sebagai sumber nilai, adat sebagai praksis sosial, dan semesta alam sebagai ruang pembacaan tanda-tanda kebesaran Tuhan.',
      ],
      source: 'Tambo Alam Minangkabau & Piagam Bukik Marapalam',
    },
    {
      id: 'bugis',
      entity: 'Bugis-Makassar',
      hatName: 'Songkok Recca',
      hatFile: 'songko-recca.svg',
      script: 'ᨔᨗᨑᨗ ᨊ ᨄᨌᨙ',
      scriptClass: 'font-lontara',
      scriptDir: 'ltr',
      quote: '“Siri’ na Pacce”',
      origin: 'Pangngaderreng • Sulawesi Selatan',
      shortDesc:
        'Dua pilar kemanusiaan masyarakat Bugis-Makassar: Siri’ adalah harga diri dan kehormatan moral yang wajib dijaga, sedangkan Pacce adalah empati mendalam untuk menanggung pedih sesama.',
      bgImage: LANDSCAPE_ASSETS.masjidMakassar,
      bgCredit: LANDSCAPE_CREDITS.masjidMakassar,
      modalTitle: 'Siri’ na Pacce: Etika Harga Diri dan Solidaritas Maritim',
      essay: [
        'Bagi pelaut dan masyarakat Bugis-Makassar, Siri’ bukan sekadar rasa malu lahiriah, melainkan martabat kemanusiaan yang membedakan manusia dari makhluk lain. Hilangnya Siri’ berarti hilangnya nilai kehidupan.',
        'Namun Siri’ yang keras diimbangi oleh Pacce (atau Pesse dalam bahasa Bugis)—rasa perih ketika melihat saudara atau sesama tertimpa musibah. Keseimbangan keduanya melahirkan solidaritas perantauan yang sangat kuat di seluruh pelabuhan Nusantara.',
      ],
      source: 'Lontara Latoa & Sistem Nilai Pangngaderreng',
    },
    /*
    {
      id: 'lampung',
      entity: 'Lampung',
      hatName: 'Kopiah Emas Tapis',
      hatFile: 'kopiah-tapis.svg',
      script: 'Piil Pesenggiri • Juluk Adok • Nemui Nyimah',
      scriptClass: 'font-serif italic',
      scriptDir: 'ltr',
      quote: '“Piil Pesenggiri”',
      origin: 'Kitab Kuntara Raja Niti',
      shortDesc:
        'Prinsip kehormatan dan tata pergaulan luhur masyarakat Lampung yang bertumpu pada keluhuran budi, keterbukaan menerima tamu (Nemui Nyimah), dan semangat gotong royong (Sakai Sambayan).',
      bgImage:
        'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=1600&q=80',
      modalTitle: 'Empat Pilar Piil Pesenggiri dalam Masyarakat Lampung',
      essay: [
        'Piil Pesenggiri merupakan falsafah hidup yang mengatur bagaimana seorang individu menjaga martabat diri sekaligus memuliakan orang lain di tengah masyarakat Saibatin maupun Pepadun.',
        'Nilai ini diwujudkan melalui empat unsur utama: Juluk Adok (menjaga nama baik dan gelar adat), Nemui Nyimah (murah hati dan terbuka terhadap tamu), Nengah Nyappur (bergaul aktif dalam masyarakat), serta Sakai Sambayan (tolong-menolong tanpa pamrih).',
      ],
      source: 'Kitab Kuntara Raja Niti & Adat Istiadat Lampung',
    },
    */
    {
      id: 'jawa',
      entity: 'Jawa',
      hatName: 'Blangkon Mataraman',
      hatFile: 'blangkon.svg',
      script: 'ꦩꦼꦩꦪꦸ ꦲꦪꦸꦤꦶꦁ ꦧꦮꦤ',
      scriptClass: 'font-jawa',
      scriptDir: 'ltr',
      quote: '“Memayu Hayuning Bawana”',
      origin: 'Kautamaning Urip • Sastra Piwulang',
      shortDesc:
        'Kewajiban luhur setiap insan untuk senantiasa memperindah, merawat, dan menjaga keselarasan dunia—baik dalam hubungan antarsesama, alam semesta, maupun Sang Pencipta.',
      bgImage: LANDSCAPE_ASSETS.prambananDua,
      bgCredit: LANDSCAPE_CREDITS.prambananDua,
      modalTitle: 'Memayu Hayuning Bawana: Kosmologi Keselarasan Jawa',
      essay: [
        'Dalam pandangan hidup Jawa, manusia tidak ditempatkan sebagai penakluk alam, melainkan sebagai penjaga harmoni jagad cilik (mikrokosmos) dan jagad gedhe (makrokosmos).',
        'Memayu Hayuning Bawana mengajak manusia mengendalikan hawa nafsu, meredam angkara, dan menghadirkan laku yang menenteramkan lingkungan sekitar agar dunia tetap lestari dan bermartabat.',
      ],
      source: 'Serat Wedhatama & Khazanah Sastra Piwulang Jawa',
    },
  ];

  // State internal
  let currentIndex = 0;
  let activeBgLayer = 'a';
  let isPausedByHover = false;
  let progressValue = 0;
  const AUTOPLAY_DURATION = 9000;
  const TICK_INTERVAL = 100;
  let autoplayTimer = null;

  // Referensi DOM dengan prefiks falsafah-*
  const bgLayerA = document.getElementById('falsafah-bg-a');
  const bgLayerB = document.getElementById('falsafah-bg-b');
  const bgCreditBadge = document.getElementById('falsafah-credit-badge');
  const bgCreditEl = document.getElementById('falsafah-bg-credit');
  const hatNavTrack = document.getElementById('falsafah-hat-track');
  const quoteWrapper = document.getElementById('falsafah-quote-wrapper');
  const quoteScript = document.getElementById('falsafah-quote-script');
  const quoteText = document.getElementById('falsafah-quote-text');
  const quoteEntity = document.getElementById('falsafah-quote-entity');
  const quoteOrigin = document.getElementById('falsafah-quote-origin');
  const quoteDesc = document.getElementById('falsafah-quote-desc');
  const progressEl = document.getElementById('falsafah-autoplay-progress');
  const btnPrev = document.getElementById('falsafah-btn-prev');
  const btnNext = document.getElementById('falsafah-btn-next');

  // Referensi Modal
  const detailModal = document.getElementById('falsafah-detail-modal');
  const btnReadMore = document.getElementById('falsafah-btn-read-more');
  const btnCloseModal = document.getElementById('falsafah-btn-close-modal');
  const modalHatPreview = document.getElementById('falsafah-modal-hat-preview');
  const modalEntityBadge = document.getElementById('falsafah-modal-entity-badge');
  const modalTitle = document.getElementById('falsafah-modal-title');
  const modalScript = document.getElementById('falsafah-modal-script');
  const modalQuote = document.getElementById('falsafah-modal-quote');
  const modalEssay = document.getElementById('falsafah-modal-essay');
  const modalSource = document.getElementById('falsafah-modal-source');

  function getCircularIndex(baseIndex, offset) {
    const len = FALSAFAH_DATA.length;
    return (((baseIndex + offset) % len) + len) % len;
  }

  function getSlotMetrics(offset) {
    const w = window.innerWidth;
    let stepPx = 205;
    if (w < 640) {
      stepPx = 132;
    } else if (w < 1024) {
      stepPx = 168;
    }

    const absOffset = Math.abs(offset);
    const x = offset * stepPx;

    let scale = 0.3;
    let opacity = 0.08;

    if (absOffset === 0) {
      scale = 1.0;
      opacity = 1.0;
    } else if (absOffset === 1) {
      scale = 0.56;
      opacity = 0.38;
    } else if (absOffset === 2) {
      scale = 0.4;
      opacity = 0.2;
    } else if (absOffset === 3) {
      scale = 0.3;
      opacity = 0.09;
    }

    return {
      x,
      scale,
      opacity,
      zIndex: 20 - absOffset,
    };
  }

  function createHatButton(itemIndex, slotOffset) {
    const item = FALSAFAH_DATA[itemIndex];
    const metrics = getSlotMetrics(slotOffset);
    const isActive = slotOffset === 0;
    const hatUrl = buildHatUrl(item.hatFile);

    const btn = document.createElement('button');
    btn.type = 'button';
    btn.setAttribute('role', 'tab');
    btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
    btn.setAttribute('aria-label', `Tampilkan falsafah ${item.entity}`);
    btn.dataset.offset = String(slotOffset);
    btn.dataset.index = String(itemIndex);

    btn.className = `hat-carousel-item group flex items-center justify-center w-40 h-40 sm:w-48 sm:h-48 focus:outline-none cursor-pointer ${
      isActive ? 'text-white' : 'text-kelabu-4 hover:text-white'
    }`;

    btn.style.zIndex = String(metrics.zIndex);
    btn.style.opacity = String(metrics.opacity);
    btn.style.transform = `translate(calc(-50% + ${metrics.x}px), -50%) scale(${metrics.scale})`;

    const artWrapper = document.createElement('div');
    artWrapper.className = `hat-svg-art w-full h-full flex items-center justify-center transition-transform duration-300 ${
      isActive ? '' : 'group-hover:scale-105'
    }`;

    btn.appendChild(artWrapper);
    renderHatAssetInto(artWrapper, hatUrl, item.hatName);

    btn.addEventListener('click', () => {
      if (slotOffset !== 0) {
        goToIndex(itemIndex, slotOffset);
      } else {
        resetAutoplayProgress();
      }
    });

    return btn;
  }

  function renderHatNavigation(stepDiff = 0) {
    if (!hatNavTrack) return;

    if (stepDiff === 0) {
      hatNavTrack.innerHTML = '';
      for (let offset = -3; offset <= 3; offset++) {
        const itemIdx = getCircularIndex(currentIndex, offset);
        hatNavTrack.appendChild(createHatButton(itemIdx, offset));
      }
      return;
    }

    hatNavTrack.innerHTML = '';
    const minOffset = Math.min(-3, -3 - stepDiff);
    const maxOffset = Math.max(3, 3 - stepDiff);
    const renderedEntries = [];

    for (let targetOffset = minOffset; targetOffset <= maxOffset; targetOffset++) {
      const itemIdx = getCircularIndex(currentIndex, targetOffset);
      const startOffset = targetOffset + stepDiff;
      const btn = createHatButton(itemIdx, startOffset);

      const isTargetActive = targetOffset === 0;
      btn.className = `hat-carousel-item group flex items-center justify-center w-40 h-40 sm:w-48 sm:h-48 focus:outline-none cursor-pointer ${
        isTargetActive ? 'text-white' : 'text-kelabu-4 hover:text-white'
      }`;

      hatNavTrack.appendChild(btn);
      renderedEntries.push({ btn, targetOffset });
    }

    void hatNavTrack.offsetWidth;

    requestAnimationFrame(() => {
      renderedEntries.forEach(({ btn, targetOffset }) => {
        const targetMetrics = getSlotMetrics(targetOffset);
        const isOutOfRange = Math.abs(targetOffset) > 3;

        btn.classList.add('is-animating');
        btn.style.zIndex = String(targetMetrics.zIndex);
        btn.style.opacity = isOutOfRange ? '0' : String(targetMetrics.opacity);
        btn.style.transform = `translate(calc(-50% + ${targetMetrics.x}px), -50%) scale(${targetMetrics.scale})`;
      });
    });
  }

  function updateBackground(bgUrl, bgCredit = '') {
    if (!bgLayerA || !bgLayerB) return;

    const incomingLayer = activeBgLayer === 'a' ? bgLayerB : bgLayerA;
    const outgoingLayer = activeBgLayer === 'a' ? bgLayerA : bgLayerB;

    incomingLayer.style.backgroundImage = `url('${bgUrl}')`;
    incomingLayer.classList.remove('bg-zoom-active');
    void incomingLayer.offsetWidth;
    incomingLayer.classList.add('bg-zoom-active');

    incomingLayer.classList.remove('opacity-0');
    incomingLayer.classList.add('opacity-100');

    outgoingLayer.classList.remove('opacity-100');
    outgoingLayer.classList.add('opacity-0');

    activeBgLayer = activeBgLayer === 'a' ? 'b' : 'a';

    // Perbarui informasi sumber gambar di pojok kanan bawah
    if (bgCreditEl && bgCreditBadge) {
      if (bgCredit) {
        bgCreditEl.textContent = bgCredit;
        bgCreditBadge.classList.remove('hidden');
      } else {
        bgCreditEl.textContent = '';
        bgCreditBadge.classList.add('hidden');
      }
    }
  }

  function updateQuoteContent(item, direction = 1) {
    if (!quoteWrapper) return;

    const slideOffset = direction >= 0 ? 14 : -14;
    quoteWrapper.style.opacity = '0';
    quoteWrapper.style.transform = `translateX(${slideOffset}px)`;

    setTimeout(() => {
      quoteScript.textContent = item.script;
      quoteScript.dir = item.scriptDir || 'ltr';
      quoteScript.className = `text-2xl sm:text-3xl md:text-[32px] text-parchment/90 leading-snug mb-1.5 tracking-wide drop-shadow-sm ${item.scriptClass}`;
      quoteText.textContent = item.quote;
      quoteEntity.textContent = item.entity.toUpperCase();
      quoteOrigin.textContent = item.origin.toUpperCase();
      quoteDesc.textContent = item.shortDesc;

      quoteWrapper.style.transition = 'none';
      quoteWrapper.style.transform = `translateX(${-slideOffset}px)`;
      void quoteWrapper.offsetWidth;

      quoteWrapper.style.transition = '';
      quoteWrapper.style.opacity = '1';
      quoteWrapper.style.transform = 'translateX(0)';
    }, 170);
  }

  function goToIndex(targetIndex, explicitStepDiff = null) {
    const len = FALSAFAH_DATA.length;
    const normalizedTarget = ((targetIndex % len) + len) % len;

    let stepDiff = explicitStepDiff;
    if (stepDiff === null) {
      let diff = normalizedTarget - currentIndex;
      if (diff > len / 2) diff -= len;
      if (diff < -len / 2) diff += len;
      stepDiff = diff;
    }

    if (stepDiff === 0) {
      resetAutoplayProgress();
      return;
    }

    currentIndex = normalizedTarget;
    const activeItem = FALSAFAH_DATA[currentIndex];

    renderHatNavigation(stepDiff);
    updateBackground(activeItem.bgImage, activeItem.bgCredit);
    updateQuoteContent(activeItem, stepDiff);
    resetAutoplayProgress();
  }

  function goNext() {
    goToIndex(currentIndex + 1, 1);
  }

  function goPrev() {
    goToIndex(currentIndex - 1, -1);
  }

  function isModalOpen() {
    return detailModal && !detailModal.classList.contains('hidden');
  }

  function resetAutoplayProgress() {
    progressValue = 0;
    if (progressEl) {
      progressEl.style.width = '0%';
    }
  }

  function startAutoplay() {
    if (autoplayTimer) clearInterval(autoplayTimer);

    autoplayTimer = setInterval(() => {
      if (document.hidden || isPausedByHover || isModalOpen()) return;

      progressValue += (TICK_INTERVAL / AUTOPLAY_DURATION) * 100;
      if (progressEl) {
        progressEl.style.width = `${Math.min(progressValue, 100)}%`;
      }

      if (progressValue >= 100) {
        goNext();
      }
    }, TICK_INTERVAL);
  }

  function openDetailModal() {
    const item = FALSAFAH_DATA[currentIndex];
    if (!item || !detailModal) return;

    renderHatAssetInto(modalHatPreview, buildHatUrl(item.hatFile), item.hatName);
    modalEntityBadge.textContent = `${item.entity.toUpperCase()} • ${item.hatName.toUpperCase()}`;
    modalTitle.textContent = item.modalTitle;
    modalScript.textContent = item.script;
    modalScript.dir = item.scriptDir || 'ltr';
    modalScript.className = `text-2xl text-serumpun-dark dark:text-parchment mb-2 ${item.scriptClass}`;
    modalQuote.textContent = item.quote;
    modalSource.textContent = item.source;

    modalEssay.innerHTML = item.essay
      .map((paragraph) => `<p>${paragraph}</p>`)
      .join('');

    detailModal.classList.remove('hidden');
    detailModal.classList.add('flex');
    document.body.style.overflow = 'hidden';
  }

  function closeDetailModal() {
    if (!detailModal) return;
    detailModal.classList.add('hidden');
    detailModal.classList.remove('flex');
    document.body.style.overflow = '';
  }

  // Event listeners
  if (btnPrev) btnPrev.addEventListener('click', goPrev);
  if (btnNext) btnNext.addEventListener('click', goNext);
  if (btnReadMore) btnReadMore.addEventListener('click', openDetailModal);
  if (btnCloseModal) btnCloseModal.addEventListener('click', closeDetailModal);

  if (detailModal) {
    detailModal.addEventListener('click', (e) => {
      if (e.target === detailModal) closeDetailModal();
    });
  }

  stageEl.addEventListener('mouseenter', () => {
    isPausedByHover = true;
  });
  stageEl.addEventListener('mouseleave', () => {
    isPausedByHover = false;
  });

  // Gestur geser sentuh (Touch Swipe)
  let touchStartX = 0;
  stageEl.addEventListener(
    'touchstart',
    (e) => {
      touchStartX = e.changedTouches[0].screenX;
    },
    { passive: true }
  );

  stageEl.addEventListener(
    'touchend',
    (e) => {
      const touchEndX = e.changedTouches[0].screenX;
      const deltaX = touchEndX - touchStartX;
      if (Math.abs(deltaX) > 45) {
        if (deltaX < 0) {
          goNext();
        } else {
          goPrev();
        }
      }
    },
    { passive: true }
  );

  // Navigasi keyboard (hanya aktif jika fokus berada di dalam section falsafah atau menutup modal)
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && isModalOpen()) {
      closeDetailModal();
      return;
    }

    if (!isModalOpen() && sectionEl.contains(document.activeElement)) {
      if (e.key === 'ArrowLeft') {
        e.preventDefault();
        goPrev();
      } else if (e.key === 'ArrowRight') {
        e.preventDefault();
        goNext();
      }
    }
  });

  // Penyesuaian responsif saat resize
  let resizeTimeout = null;
  window.addEventListener('resize', () => {
    clearTimeout(resizeTimeout);
    resizeTimeout = setTimeout(() => {
      renderHatNavigation(0);
    }, 100);
  });

  // Preload seluruh file SVG topi adat di latar belakang agar perpindahan slide instan
  Promise.allSettled(
    FALSAFAH_DATA.map((item) => fetchNormalizedSvg(buildHatUrl(item.hatFile)))
  ).then(() => {
    renderHatNavigation(0);
  });

  // Render awal
  const initialItem = FALSAFAH_DATA[currentIndex];
  if (bgLayerA) {
    bgLayerA.style.backgroundImage = `url('${initialItem.bgImage}')`;
  }
  if (bgCreditEl && bgCreditBadge) {
    bgCreditEl.textContent = initialItem.bgCredit || '';
    bgCreditBadge.classList.toggle('hidden', !initialItem.bgCredit);
  }
  renderHatNavigation(0);
  startAutoplay();
}