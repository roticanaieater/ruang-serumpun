import { HERO_BG_ASSETS } from '../../assets/media-assets.js';

export function initHeroRotation() {
    const layerA = document.getElementById('hero-bg-layer-a');
    const layerB = document.getElementById('hero-bg-layer-b');

    if (!layerA || !layerB) return;

    let currentHeroIdx = Math.floor(Math.random() * HERO_BG_ASSETS.length);
    let activeLayer = 'A';

    layerA.src = HERO_BG_ASSETS[currentHeroIdx];

    function rotateBackground() {
        currentHeroIdx = (currentHeroIdx + 1) % HERO_BG_ASSETS.length;
        const nextUrl = HERO_BG_ASSETS[currentHeroIdx];

        if (activeLayer === 'A') {
            layerB.src = nextUrl;
            layerB.onload = () => {
                layerB.classList.replace('opacity-0', 'opacity-100');
                layerA.classList.replace('opacity-100', 'opacity-0');
                activeLayer = 'B';
            };
        } else {
            layerA.src = nextUrl;
            layerA.onload = () => {
                layerA.classList.replace('opacity-0', 'opacity-100');
                layerB.classList.replace('opacity-100', 'opacity-0');
                activeLayer = 'A';
            };
        }
    }

    setInterval(rotateBackground, 7000);
}