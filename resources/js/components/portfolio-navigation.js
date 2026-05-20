/**
 * Handles sticky navbar styling, active section highlighting,
 * and the mobile navigation toggle for the public landing page.
 */
export function createPortfolioNavigation() {
    const nav = document.querySelector('[data-portfolio-nav]');

    if (!nav) {
        return null;
    }

    const toggleButton = nav.querySelector('[data-nav-toggle]');
    const mobileMenu = nav.querySelector('[data-mobile-menu]');
    const openIcon = nav.querySelector('[data-nav-icon="open"]');
    const closeIcon = nav.querySelector('[data-nav-icon="close"]');
    const links = [...nav.querySelectorAll('[data-section-link]')];
    const sections = links
        .map((link) => link.dataset.sectionLink)
        .filter((value, index, array) => value && array.indexOf(value) === index)
        .map((id) => document.getElementById(id))
        .filter(Boolean);

    let activeSectionId = sections[0]?.id ?? '';

    /**
     * Updates mobile menu visibility and keeps the toggle button accessible.
     */
    function setMenuState(isOpen) {
        if (!toggleButton || !mobileMenu) {
            return;
        }

        toggleButton.setAttribute('aria-expanded', String(isOpen));
        mobileMenu.classList.toggle('hidden', !isOpen);
        openIcon?.classList.toggle('hidden', isOpen);
        closeIcon?.classList.toggle('hidden', !isOpen);
    }

    /**
     * Adds a visual scrolled state once the visitor moves past the top.
     */
    function updateScrolledState() {
        nav.classList.toggle('is-scrolled', window.scrollY > 12);
    }

    /**
     * Highlights whichever section is currently most relevant on screen.
     */
    function updateActiveLinks(sectionId) {
        activeSectionId = sectionId;

        links.forEach((link) => {
            const isActive = link.dataset.sectionLink === activeSectionId;

            link.classList.toggle('is-active', isActive);

            if (isActive) {
                link.setAttribute('aria-current', 'page');
                return;
            }

            link.removeAttribute('aria-current');
        });
    }

    /**
     * Provides a scroll-based fallback when IntersectionObserver is unavailable.
     */
    function updateActiveSectionFromScroll() {
        if (!sections.length) {
            return;
        }

        let currentSection = sections[0];

        for (let index = sections.length - 1; index >= 0; index -= 1) {
            const section = sections[index];
            const bounds = section.getBoundingClientRect();

            if (bounds.top <= window.innerHeight * 0.35) {
                currentSection = section;
                break;
            }
        }

        updateActiveLinks(currentSection.id);
    }

    /**
     * Tracks section visibility for smoother active-link updates.
     */
    function observeSections() {
        if (!('IntersectionObserver' in window) || !sections.length) {
            window.addEventListener('scroll', updateActiveSectionFromScroll, { passive: true });
            updateActiveSectionFromScroll();
            return;
        }

        const observer = new IntersectionObserver(
            (entries) => {
                const visibleEntries = entries
                    .filter((entry) => entry.isIntersecting)
                    .sort((left, right) => right.intersectionRatio - left.intersectionRatio);

                if (visibleEntries[0]) {
                    updateActiveLinks(visibleEntries[0].target.id);
                }
            },
            {
                rootMargin: '-25% 0px -45% 0px',
                threshold: [0.15, 0.35, 0.6],
            },
        );

        sections.forEach((section) => observer.observe(section));
    }

    return {
        /**
         * Bind all public navigation events once the page has loaded.
         */
        init() {
            toggleButton?.addEventListener('click', () => {
                const isExpanded = toggleButton.getAttribute('aria-expanded') === 'true';
                setMenuState(!isExpanded);
            });

            links.forEach((link) => {
                link.addEventListener('click', () => setMenuState(false));
            });

            window.addEventListener('scroll', updateScrolledState, { passive: true });
            window.addEventListener('resize', () => {
                if (window.innerWidth >= 768) {
                    setMenuState(false);
                }
            });

            updateScrolledState();
            updateActiveLinks(activeSectionId);
            observeSections();
        },
    };
}
