window.addEventListener("scroll", function() {
        const btn = document.getElementById("scrollToTopBtn");
        if (btn) {
            if (window.scrollY > 280) {
                btn.classList.remove("hidden");
            } else {
                btn.classList.add("hidden");
            }
        }
    });

const heroElement = document.querySelector('.hero-swiper');
        const heroMobileViewport = window.matchMedia('(max-width: 767px)');
        let heroSwiper;

        function selectedHeroMedia(slide) {
            if (!slide) return null;
            const responsiveMedia = slide.querySelector(heroMobileViewport.matches ? '.hero-mobile-media' : '.hero-desktop-media');
            return (responsiveMedia || slide).querySelector('img, video');
        }

        function adjustHeroSwiperHeight() {
            const slide = heroSwiper?.slides[heroSwiper.activeIndex] || heroElement?.querySelector('.swiper-slide');
            const media = selectedHeroMedia(slide);
            if (!media) return;
            const width = media.naturalWidth || media.videoWidth;
            const height = media.naturalHeight || media.videoHeight;
            if (width && height) heroElement.style.height = `${heroElement.clientWidth * height / width}px`;
        }

        function syncHeroMedia() {
            const activeSlide = heroSwiper?.slides[heroSwiper.activeIndex];
            const activeMedia = selectedHeroMedia(activeSlide);
            heroElement.querySelectorAll('video').forEach(video => {
                if (video === activeMedia) {
                    if (!video.hasAttribute('src')) video.src = video.dataset.src;
                    video.play().catch(() => {});
                } else {
                    video.pause();
                }
            });
            adjustHeroSwiperHeight();
        }

        heroElement?.querySelectorAll('img, video').forEach(media => {
            media.addEventListener('load', adjustHeroSwiperHeight);
            media.addEventListener('loadedmetadata', adjustHeroSwiperHeight);
        });

        if (heroElement && typeof Swiper !== 'undefined') {
        heroSwiper = new Swiper(heroElement, {
            // Optional parameters
            loop: true,

            // Navigation arrows
            navigation: {
                nextEl: '.hero-swiper-button-next',
                prevEl: '.hero-swiper-button-prev',
            },

            pagination: {
                el: '.hero-swiper-pagination',
                clickable: true,
            },
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            on: {
                slideChange: syncHeroMedia,
                resize: syncHeroMedia,
            }
        });
        syncHeroMedia();
        heroMobileViewport.addEventListener('change', syncHeroMedia);
        }

const newArrivalElement = document.querySelector('.new-arrival-swiper');
if (newArrivalElement && typeof Swiper !== 'undefined') {
    new Swiper(newArrivalElement, {
             loop: true,
             slidesPerView: 3.5,
             spaceBetween: 12,
             navigation: {
                 nextEl: '.new-arrival-swiper-button-next',
                 prevEl: '.new-arrival-swiper-button-prev',
             },
             centeredSlides: true,
             autoplay: {
                 delay: 3000,
                 disableOnInteraction: false,
             },
             breakpoints: {
                 640: {
                     slidesPerView: 2.3,
                     spaceBetween: 16
                 },
                 1024: {
                     slidesPerView: 3.8,
                     spaceBetween: 50
                 }
             }

    });
}

// Mobile Header & Drawer JS Actions
        function toggleMobileSearch(isOpen) {
            const modal = document.getElementById('mobileSearchModal');
            const content = modal.querySelector('.transform');
            const header = document.querySelector('header');
            if (isOpen) {
                if (header) {
                    header.classList.remove('z-40');
                    header.classList.add('z-[99999]');
                }
                modal.classList.remove('hidden');
                setTimeout(() => {
                    modal.classList.remove('opacity-0');
                    modal.classList.add('opacity-100');
                    content.classList.remove('-translate-y-full');
                    content.classList.add('translate-y-0');
                    document.getElementById('mobileSearchInput').focus();
                }, 10);
            } else {
                modal.classList.remove('opacity-100');
                modal.classList.add('opacity-0');
                content.classList.remove('translate-y-0');
                content.classList.add('-translate-y-full');
                setTimeout(() => {
                    modal.classList.add('hidden');
                    if (header) {
                        header.classList.remove('z-[99999]');
                        header.classList.add('z-40');
                    }
                }, 300);
            }
        }

        function toggleMobileDrawer(isOpen) {
            const drawer = document.getElementById('mobileDrawer');
            const content = drawer.querySelector('.transform');
            const header = document.querySelector('header');
            if (isOpen) {
                if (header) {
                    header.classList.remove('z-40');
                    header.classList.add('z-[99999]');
                }
                drawer.classList.remove('hidden');
                setTimeout(() => {
                    drawer.classList.remove('opacity-0');
                    drawer.classList.add('opacity-100');
                    content.classList.remove('-translate-x-full');
                    content.classList.add('translate-x-0');
                }, 10);
            } else {
                drawer.classList.remove('opacity-100');
                drawer.classList.add('opacity-0');
                content.classList.remove('translate-x-0');
                content.classList.add('-translate-x-full');
                setTimeout(() => {
                    drawer.classList.add('hidden');
                    if (header) {
                        header.classList.remove('z-[99999]');
                        header.classList.add('z-40');
                    }
                }, 300);
            }
        }

        function toggleDrawerSubmenu(submenuId, button) {
            const submenu = document.getElementById(submenuId);
            const arrow = button.querySelector('.fi-rr-angle-small-down');

            // Check if open
            const isHidden = submenu.classList.contains('hidden');

            // Close other open submenus first for accordion behavior
            const allSubmenus = button.parentElement.parentElement.querySelectorAll('[id^="submenu-"]');
            allSubmenus.forEach(sub => {
                if (sub.id !== submenuId) {
                    sub.classList.add('hidden');
                    const subBtn = sub.previousElementSibling;
                    if (subBtn) {
                        const subArrow = subBtn.querySelector('.fi-rr-angle-small-down');
                        if (subArrow) subArrow.classList.remove('rotate-180');
                    }
                }
            });

            if (isHidden) {
                submenu.classList.remove('hidden');
                if (arrow) arrow.classList.add('rotate-180');
            } else {
                submenu.classList.add('hidden');
                if (arrow) arrow.classList.remove('rotate-180');
            }
        }

const offer = document.getElementById('offer_modal');
if (heroElement && offer && !sessionStorage.getItem('gopinath-alankar-offer-seen')) {
    function showOffer() {
        window.clearTimeout(offerTimer);
        window.removeEventListener('scroll', showOfferAfterScroll);
        offer.showModal();
        sessionStorage.setItem('gopinath-alankar-offer-seen', '1');
    }

    function showOfferAfterScroll() {
        if (window.scrollY > 700) showOffer();
    }

    const offerTimer = window.setTimeout(showOffer, 10000);
    window.addEventListener('scroll', showOfferAfterScroll, { passive: true });
}

function searchCatalogue(input) {
    const query = input.value.trim();
    if (!query) return;
    const destination = new URL(input.dataset.catalogue, location.href);
    destination.searchParams.set('q', query);
    location.assign(destination);
}

const desktopSearch = document.getElementById('header2-desktop-search-input');

function bindSuggestions(input, mode) {
    if (!input) return;
    const part = name => document.getElementById(`header2-${mode}-search-${name}`);
    const wrapper = part('wrapper');
    const dropdown = part('dropdown');
    const results = part('results');
    const loading = part('loading');
    const empty = part('no-results');
    const noMatches = empty.textContent.trim();
    dropdown.setAttribute('aria-live', 'polite');
    input.autocomplete = 'off';
    input.maxLength = 100;
    let timer, pending;

    function close() {
        clearTimeout(timer);
        pending?.abort();
        dropdown.classList.add('hidden');
    }

    function suggest() {
        close();
        const query = input.value.trim();
        if (!query) return;
        results.replaceChildren();
        empty.classList.add('hidden');
        loading.classList.remove('hidden');
        dropdown.classList.remove('hidden');
        timer = setTimeout(async () => {
            pending = new AbortController();
            const { signal } = pending;
            const url = new URL(input.closest('[data-search-api]').dataset.searchApi, location.href);
            url.searchParams.set('q', query);
            url.searchParams.set('suggestions', '1');
            try {
                const response = await fetch(url, { signal, headers: { Accept: 'application/json' } });
                if (!response.ok) throw new Error('Search unavailable');
                const { data: products } = await response.json();
                if (signal.aborted) return;
                empty.textContent = noMatches;
                empty.classList.toggle('hidden', products.length > 0);
                for (const product of products) {
                    const link = document.createElement('a');
                    link.href = product.url;
                    link.textContent = product.name;
                    link.className = 'block px-4 py-3 text-sm text-gray-800 hover:bg-gray-50';
                    results.append(link);
                }
            } catch {
                if (signal.aborted) return;
                empty.textContent = 'Suggestions unavailable. Press Enter to search.';
                empty.classList.remove('hidden');
            } finally {
                if (!signal.aborted) loading.classList.add('hidden');
            }
        }, 300);
    }

    input.addEventListener('input', suggest);
    input.addEventListener('focus', suggest);
    wrapper.addEventListener('keydown', event => {
        if (event.key === 'Escape') close();
    });
    document.addEventListener('pointerdown', event => {
        if (!wrapper.contains(event.target)) close();
    });
    wrapper.addEventListener('focusout', event => {
        if (event.relatedTarget && !wrapper.contains(event.relatedTarget)) close();
    });
}

bindSuggestions(desktopSearch, 'desktop');
bindSuggestions(document.getElementById('mobileSearchInput'), 'mobile');
const catalogueFilters = document.querySelector('.catalogue-filters');
if (catalogueFilters && window.matchMedia('(max-width: 700px)').matches && !catalogueFilters.querySelector('[role="alert"]')) {
    catalogueFilters.open = false;
}
desktopSearch?.addEventListener('keydown', (event) => {
    if (event.key === 'Enter') searchCatalogue(desktopSearch);
});
desktopSearch?.parentElement.querySelector('button')?.addEventListener('click', () => searchCatalogue(desktopSearch));

document.querySelector('[data-copy-design]')?.addEventListener('click', async () => {
    const link = document.getElementById('design-link');
    const status = document.getElementById('copy-design-status');
    try {
        await navigator.clipboard.writeText(link.value);
        status.textContent = 'Link copied.';
    } catch {
        link.select();
        status.textContent = 'The link is selected. Copy it with your keyboard.';
    }
});
