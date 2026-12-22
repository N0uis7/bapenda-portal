/* Portal UI feedback helpers and scrollable masonry gallery controller */
(function () {
    'use strict';

    function isMotionPaused() {
        return (
            document.documentElement.classList.contains('a11y-pause-animations') ||
            window.matchMedia('(prefers-reduced-motion: reduce)').matches
        );
    }

    function initGalleryMasonry() {
        const scrollBox = document.getElementById('galleryScrollBox');
        const masonryGrid = document.getElementById('galleryMasonryGrid');
        const searchInput = document.getElementById('gallerySearchInput');
        const filterPills = document.querySelectorAll('[data-gallery-filter]');
        const scrollBtn = document.getElementById('galleryScrollBtn');
        const fadeMask = document.getElementById('galleryFadeMask');
        const emptyState = document.getElementById('galleryEmptyState');
        const resetBtn = document.getElementById('galleryResetFilterBtn');

        if (!scrollBox || !masonryGrid) return;

        const items = Array.from(masonryGrid.querySelectorAll('.bpd-gallery-item'));
        let activeFilter = 'all';
        let observer = null;

        function revealVisibleItemsImmediately() {
            items.forEach((item) => {
                if (!item.classList.contains('d-none')) {
                    item.classList.add('is-visible');
                }
            });
        }

        function setupObserver() {
            if (observer) {
                observer.disconnect();
                observer = null;
            }

            if (isMotionPaused() || !('IntersectionObserver' in window)) {
                revealVisibleItemsImmediately();
                return;
            }

            observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                },
                { root: scrollBox, threshold: 0.06, rootMargin: '0px 0px 40px 0px' }
            );

            items.forEach((item) => {
                if (!item.classList.contains('d-none') && !item.classList.contains('is-visible')) {
                    observer.observe(item);
                }
            });
        }

        function updateScrollState() {
            if (!scrollBtn || !fadeMask) return;

            const maxScroll = scrollBox.scrollHeight - scrollBox.clientHeight;
            if (maxScroll <= 10) {
                fadeMask.classList.add('is-hidden');
                scrollBtn.classList.add('is-hidden');
                return;
            }

            scrollBtn.classList.remove('is-hidden');
            const atBottom = scrollBox.scrollTop >= maxScroll - 14;
            const icon = scrollBtn.querySelector('i');

            if (atBottom) {
                fadeMask.classList.add('is-hidden');
                scrollBtn.dataset.dir = 'up';
                scrollBtn.setAttribute('aria-label', 'Kembali ke atas galeri');
                scrollBtn.setAttribute('title', 'Kembali ke atas galeri');
                if (icon) {
                    icon.className = 'bi bi-arrow-up';
                }
            } else {
                fadeMask.classList.remove('is-hidden');
                scrollBtn.dataset.dir = 'down';
                scrollBtn.setAttribute('aria-label', 'Gulir galeri ke bawah');
                scrollBtn.setAttribute('title', 'Gulir galeri ke bawah');
                if (icon) {
                    icon.className = 'bi bi-arrow-down';
                }
            }
        }

        function applyFilters() {
            const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
            let visibleCount = 0;

            items.forEach((item) => {
                const cat = (item.dataset.category || '').toLowerCase();
                const haystack = item.dataset.search || '';

                const matchesCategory =
                    activeFilter === 'all' ||
                    cat === activeFilter ||
                    (activeFilter === 'publikasi' && (cat === 'infografis' || cat === 'publikasi'));

                const matchesSearch = keyword === '' || haystack.includes(keyword);
                const show = matchesCategory && matchesSearch;

                item.classList.toggle('d-none', !show);
                if (show) {
                    visibleCount++;
                    if (isMotionPaused()) {
                        item.classList.add('is-visible');
                    }
                }
            });

            if (emptyState) {
                emptyState.classList.toggle('d-none', visibleCount > 0);
            }

            scrollBox.scrollTop = 0;
            setupObserver();
            requestAnimationFrame(updateScrollState);
        }

        filterPills.forEach((pill) => {
            pill.addEventListener('click', () => {
                activeFilter = pill.getAttribute('data-gallery-filter') || 'all';
                filterPills.forEach((btn) => {
                    const isActive = btn === pill;
                    btn.classList.toggle('active', isActive);
                    btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
                });
                applyFilters();
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', applyFilters);
        }

        if (resetBtn) {
            resetBtn.addEventListener('click', () => {
                if (searchInput) searchInput.value = '';
                activeFilter = 'all';
                filterPills.forEach((btn) => {
                    const isAll = btn.getAttribute('data-gallery-filter') === 'all';
                    btn.classList.toggle('active', isAll);
                    btn.setAttribute('aria-pressed', isAll ? 'true' : 'false');
                });
                applyFilters();
            });
        }

        if (scrollBtn) {
            scrollBtn.addEventListener('click', () => {
                const behavior = isMotionPaused() ? 'auto' : 'smooth';
                if (scrollBtn.dataset.dir === 'up') {
                    scrollBox.scrollTo({ top: 0, behavior });
                } else {
                    scrollBox.scrollBy({ top: 350, behavior });
                }
            });
        }

        scrollBox.addEventListener('scroll', updateScrollState, { passive: true });
        window.addEventListener('resize', updateScrollState);

        masonryGrid.querySelectorAll('img').forEach((img) => {
            if (!img.complete) {
                img.addEventListener('load', updateScrollState, { once: true });
            }
        });

        const htmlObserver = new MutationObserver(() => {
            if (isMotionPaused()) {
                revealVisibleItemsImmediately();
            }
        });
        htmlObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });

        setupObserver();
        updateScrollState();
    }

    function initNavbarSubmenus() {
        const toggles = document.querySelectorAll('.bpd-submenu-toggle');
        if (!toggles.length) return;

        toggles.forEach((btn) => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                const submenu = btn.nextElementSibling;
                if (!submenu) return;
                const willOpen = !submenu.classList.contains('show');
                submenu.classList.toggle('show', willOpen);
                btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            });
        });

        document.addEventListener('click', (e) => {
            if (!(e.target instanceof Element) || !e.target.closest('.dropdown-submenu')) {
                document.querySelectorAll('.bpd-submenu-list.show').forEach((menu) => {
                    menu.classList.remove('show');
                    const toggle = menu.previousElementSibling;
                    if (toggle) toggle.setAttribute('aria-expanded', 'false');
                });
            }
        });
    }

    function initPagePreloader() {
        const preloader = document.getElementById('bpdPreloader');
        const bar = document.getElementById('bpdPreloaderBar');
        if (!preloader || !bar) return;

        let progress = 0;
        let timerId = null;
        let safetyId = null;

        function setProgress(val) {
            progress = Math.min(100, Math.max(0, Math.round(val)));
            bar.style.width = `${progress}%`;
        }

        function startProgress() {
            clearInterval(timerId);
            clearTimeout(safetyId);
            preloader.classList.remove('is-hidden');
            setProgress(18);

            timerId = setInterval(() => {
                if (progress < 86) {
                    setProgress(progress + Math.max(4, (90 - progress) * 0.25));
                }
            }, 60);

            safetyId = setTimeout(finishPreloader, 4500);
        }

        function finishPreloader() {
            clearInterval(timerId);
            clearTimeout(safetyId);
            setProgress(100);
            setTimeout(() => {
                preloader.classList.add('is-hidden');
            }, 140);
        }

        if (document.readyState === 'complete') {
            finishPreloader();
        } else {
            startProgress();
            window.addEventListener('load', finishPreloader, { once: true });
        }

        window.addEventListener('pageshow', (e) => {
            if (e.persisted) {
                clearInterval(timerId);
                clearTimeout(safetyId);
                setProgress(100);
                preloader.classList.add('is-hidden');
            }
        });

        document.addEventListener('click', (e) => {
            if (e.defaultPrevented || e.button !== 0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) {
                return;
            }
            if (!(e.target instanceof Element)) return;
            const link = e.target.closest('a[href]');
            if (!link) return;

            const rawHref = (link.getAttribute('href') || '').trim();
            if (
                !rawHref ||
                rawHref.startsWith('#') ||
                rawHref.startsWith('tel:') ||
                rawHref.startsWith('mailto:') ||
                rawHref.startsWith('javascript:') ||
                link.target === '_blank' ||
                link.hasAttribute('download')
            ) {
                return;
            }

            try {
                const targetUrl = new URL(link.href, window.location.href);
                if (targetUrl.origin !== window.location.origin) return;
                if (
                    targetUrl.pathname === window.location.pathname &&
                    targetUrl.search === window.location.search &&
                    targetUrl.hash
                ) {
                    return;
                }
                startProgress();
            } catch (_) {}
        });
    }

    initPagePreloader();

    document.addEventListener('DOMContentLoaded', () => {
        initGalleryMasonry();
        initNavbarSubmenus();
    });
})();
