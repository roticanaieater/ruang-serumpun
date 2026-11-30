// resources/js/pages/home.js
import { initHeroRotation } from '../sections/home/hero.js';
import { initSejarahNusantara, updateTimelineProgressBar } from '../sections/home/sejarah-nusantara.js';
import { initBudayaSection, positionBudayaCarousel } from '../sections/home/warisan-kita.js';
import { initMariBergabung } from '../sections/home/bergabung.js';

document.addEventListener('DOMContentLoaded', () => {
    initHeroRotation();
    initSejarahNusantara();
    initBudayaSection();
    initMariBergabung();

    setTimeout(() => {
        updateTimelineProgressBar();
        positionBudayaCarousel();
    }, 120);
});

window.addEventListener('resize', () => {
    updateTimelineProgressBar();
    positionBudayaCarousel();
});