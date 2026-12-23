import './bootstrap';

const dropdowns = [...document.querySelectorAll('.nav-dropdown')];
const navigation = document.querySelector('#main-navigation');
const mobileNavigationToggle = document.querySelector('#mobile-nav-toggle');

function closeDropdowns() {
    dropdowns.forEach((dropdown) => {
        dropdown.dataset.open = 'false';
        dropdown.querySelector('.dropdown-trigger')?.setAttribute('aria-expanded', 'false');
    });
}

function closeMobileNavigation() {
    if (!navigation || !mobileNavigationToggle) {
        return;
    }

    navigation.dataset.open = 'false';
    mobileNavigationToggle.setAttribute('aria-expanded', 'false');
}

mobileNavigationToggle?.addEventListener('click', () => {
    const shouldOpen = navigation?.dataset.open !== 'true';

    closeDropdowns();
    navigation.dataset.open = String(shouldOpen);
    mobileNavigationToggle.setAttribute('aria-expanded', String(shouldOpen));
});

dropdowns.forEach((dropdown) => {
    const trigger = dropdown.querySelector('.dropdown-trigger');

    trigger?.addEventListener('click', () => {
        const shouldOpen = dropdown.dataset.open !== 'true';

        closeDropdowns();

        if (shouldOpen) {
            dropdown.dataset.open = 'true';
            trigger.setAttribute('aria-expanded', 'true');
        }
    });

    dropdown.querySelector('.dropdown-menu')?.addEventListener('click', (event) => {
        if (event.target.closest('a')) {
            closeDropdowns();
        }
    });
});

document.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) {
        return;
    }

    if (!event.target.closest('.nav-dropdown')) {
        closeDropdowns();
    }

    if (!event.target.closest('.nav') && navigation?.dataset.open === 'true') {
        closeMobileNavigation();
    }

    if (event.target.closest('#main-navigation a')) {
        closeDropdowns();
        closeMobileNavigation();
    }
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeDropdowns();
        closeMobileNavigation();
    }
});

document.querySelectorAll('[data-service-slider]').forEach((slider) => {
    const track = slider.querySelector('[data-service-track]');
    const slides = [...track.querySelectorAll('.card')];
    const previous = slider.querySelector('[data-service-previous]');
    const next = slider.querySelector('[data-service-next]');
    const pagination = slider.querySelector('[data-service-pages]');
    const current = slider.querySelector('[data-service-current]');
    const pageCountLabel = slider.querySelector('[data-service-page-count]');
    let pageSize = 0;
    let pageCount = 1;
    let activePage = 0;
    let dots = [];
    let updateFrame = 0;

    function getPageSize() {
        const slideWidth = slides[0].getBoundingClientRect().width;
        const gap = Number.parseFloat(getComputedStyle(track).columnGap) || 0;

        return Math.max(1, Math.round((track.clientWidth + gap) / (slideWidth + gap)));
    }

    function renderPagination() {
        pageCount = Math.ceil(slides.length / pageSize);
        pagination.replaceChildren();
        dots = Array.from({ length: pageCount }, (_, page) => {
            const firstService = page * pageSize + 1;
            const lastService = Math.min(firstService + pageSize - 1, slides.length);
            const dot = document.createElement('button');

            dot.type = 'button';
            dot.className = 'service-dot';
            dot.setAttribute('aria-label', `Tampilkan layanan ${firstService} sampai ${lastService}`);
            dot.setAttribute('aria-current', 'false');
            dot.addEventListener('click', () => goToPage(page));
            pagination.append(dot);

            return dot;
        });

        pageCountLabel.textContent = String(pageCount).padStart(2, '0');
    }

    function updateActivePage() {
        const measuredPageSize = getPageSize();

        if (measuredPageSize !== pageSize) {
            pageSize = measuredPageSize;
            renderPagination();
        }

        const trackLeft = track.getBoundingClientRect().left + track.clientLeft;
        const pageAnchors = dots.map((_, page) => page * pageSize);

        activePage = pageAnchors.reduce((closestPage, slideIndex, page) => {
            const distance = Math.abs(slides[slideIndex].getBoundingClientRect().left - trackLeft);
            const closestDistance = Math.abs(slides[pageAnchors[closestPage]].getBoundingClientRect().left - trackLeft);

            return distance < closestDistance ? page : closestPage;
        }, 0);

        dots.forEach((dot, page) => {
            const isActive = page === activePage;

            dot.classList.toggle('is-active', isActive);
            dot.setAttribute('aria-current', String(isActive));
        });

        current.textContent = String(activePage + 1).padStart(2, '0');
        previous.disabled = activePage === 0;
        next.disabled = activePage === pageCount - 1;
    }

    function goToPage(page) {
        const boundedPage = Math.max(0, Math.min(page, pageCount - 1));
        const slide = slides[boundedPage * pageSize];

        if (!slide) {
            return;
        }

        const left = track.scrollLeft + slide.getBoundingClientRect().left - track.getBoundingClientRect().left;

        track.scrollTo({
            left,
            behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
        });
    }

    previous.addEventListener('click', () => goToPage(activePage - 1));
    next.addEventListener('click', () => goToPage(activePage + 1));

    track.addEventListener('scroll', () => {
        if (updateFrame) {
            return;
        }

        updateFrame = requestAnimationFrame(() => {
            updateActivePage();
            updateFrame = 0;
        });
    }, { passive: true });

    window.addEventListener('resize', updateActivePage);
    updateActivePage();
});

const galleryToggle = document.querySelector('[data-gallery-toggle]');
const galleryExtras = [...document.querySelectorAll('.gallery-item-extra')];

galleryToggle?.addEventListener('click', () => {
    const shouldExpand = galleryToggle.getAttribute('aria-expanded') !== 'true';

    galleryExtras.forEach((item) => {
        item.hidden = !shouldExpand;
    });

    galleryToggle.setAttribute('aria-expanded', String(shouldExpand));
    galleryToggle.firstChild.textContent = shouldExpand ? 'Tampilkan lebih sedikit ' : 'Selengkapnya ';
});
