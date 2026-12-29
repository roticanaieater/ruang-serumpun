document.addEventListener('DOMContentLoaded', () => {
    // getting main modal elements
    const modal = document.getElementById('region-modal');
    const backdrop = document.getElementById('region-modal-backdrop');
    const dialog = document.getElementById('region-modal-dialog');

    // other pages has no modal, so if elements arent founded, stop initialization
    if (!modal) return;

    const openButton = document.getElementById('open-region-modal-btn');
    const closeButton = document.getElementById('region-modal-close-btn');
    const closeMobileButton = document.getElementById('region-modal-close-mobile');

    const sliderThumb = document.getElementById('region-slider-thumb');
    const tabs = Array.from(document.querySelectorAll('.region-tab-btn'));
    const panels = Array.from(document.querySelectorAll('.region-tab-panel'));

    //2. early state
    let activeTab = 'indonesia';
    let closeTimer = null;

    //3. setting the positition of slider and active panel
    function updateSliderThumb() {
        const activeButton = tabs.find(
            (tab) => tab.dataset.tab === activeTab
        );

        if (!activeButton || !sliderThumb) return;

        sliderThumb.style.width = `${activeButton.offsetWidth}px`;
        sliderThumb.style.transform = 
            `translateX(${activeButton.offsetLeft - 4}px)`;

        tabs.forEach((tab) => {
            const isActive = tab === activeButton;
            tab.setAttribute('aria-selected', String(isActive));

            tab.classList.toggle('text-serumpun-dark', isActive);
            tab.classList.toggle('text-white/80', !isActive);
            tab.classList.toggle('hover:text-white', !isActive);
        });

        panels.forEach((panel) => {
            panels.classList.toggle(
                'hidden',
                panel.id !== `tab-panel-${activeTab}`
            );
        });
    }

    //4. changing active tab
    function setActiveTab(tabName) {
        const availableTabs = ['indonesia', 'malaysia', 'lainnya'];

        if (!availableTabs.includes(tabName)) return;

        activeTab = tabName;
        updateSliderThumb();
    }

    //5. opening modal
    function openRegionModal() {
        clearTimeout(closeTimer);

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        requestAnimationFrame(() => {
            backdrop.classList.remove('opacity-0');
            backdrop.classList.add('opacity-0');

            dialog.classList.remove('opacity-0', 'scale-[0.97]');
            dialog.classList.add('opacity-100', 'scale-100');

            updateSliderThumb();
        });
    }

    //6. closing modal
    function closeRegionModal() {
        backdrop.classList.add('opacity-0');
        backdrop.classList.remove('opacity-100');

        dialog.classList.add('opacity-0', 'scale-[0.97]');
        dialog.classList.remove('opacity-100', 'scale-100');

        closeTimer = setTimeout(() => {
            modal.classList.add('hidden');
        },);

    }

    //7. open and close buttons event listeners
    if (openButton) {
        openButton.addEventListener('click', openRegionModal);
    }

    if(closeButton) {
        closeButton.addEventListener('click', closeRegionModal);
    }

    backdrop.addEventListener('clicl', closeRegionModal);

    //8. event listener of three tabs
    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            setActiveTab(tab.dataset.tab);
        });
    });

    //9. close modal with esc key
    document.addEventListener('keydown', (event) => {
        if (
            event.key === 'Escape' &&
            !modal.classList.contains('hidden')
        ) {
            closeRegionModal();
        }
    });

    //10. adjust sllider position when window is resized
    window.addEventListener('resize', updateSliderThumb);

    setActiveTab('indonesia');
});