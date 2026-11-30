// resources/js/utils/svg-loader.js
export const svgFileCache = new Map();

export async function injectExternalSvg(containerEl, url, extraClasses = 'w-full h-full') {
    if (!containerEl || !url) return;

    try {
        let svgText = svgFileCache.get(url);
        if (!svgText) {
            const response = await fetch(url);
            if (!response.ok) throw new Error(`Gagal memuat SVG: ${url}`);
            svgText = await response.text();
            svgFileCache.set(url, svgText);
        }

        containerEl.innerHTML = svgText;
        const svgEl = containerEl.querySelector('svg');
        if (svgEl) {
            svgEl.removeAttribute('width');
            svgEl.removeAttribute('height');
            svgEl.setAttribute('class', `${extraClasses} drop-shadow-sm`);
        }
    } catch (err) {
        containerEl.innerHTML = `
            <div class="w-full h-full rounded-xl border border-dashed border-current/30 flex items-center justify-center opacity-50 text-[10px] font-mono text-center p-2">
                SVG
            </div>
        `;
    }
}