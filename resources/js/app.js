const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const reveals = document.querySelectorAll('[data-reveal]');
const heroJourney = document.querySelector('[data-hero-journey]');
const atlasMaps = document.querySelectorAll('[data-atlas-map]');

if (atlasMaps.length && !reduceMotion) document.documentElement.classList.add('gs-motion-ready');

atlasMaps.forEach((map) => {
    import('./visualizations/opportunity-atlas.js')
        .then(({ initializeOpportunityAtlas }) => initializeOpportunityAtlas(map));
});

if (heroJourney) {
    // With reduced motion the scene still renders, as a single static frame.
    const initializeHero = () => import('./visualizations/hero-journey.js')
        .then(({ createHeroJourney }) => createHeroJourney(heroJourney, { animate: !reduceMotion }))
        .catch(() => heroJourney.classList.add('is-fallback'));

    if ('IntersectionObserver' in window) {
        const heroObserver = new IntersectionObserver((entries) => {
            if (!entries.some((entry) => entry.isIntersecting)) return;
            heroObserver.disconnect();
            initializeHero();
        }, { rootMargin: '240px' });
        heroObserver.observe(heroJourney);
    } else {
        initializeHero();
    }
}

if (!reduceMotion && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    reveals.forEach((element) => observer.observe(element));
} else {
    reveals.forEach((element) => element.classList.add('is-visible'));
}

document.addEventListener('keydown', (event) => {
    if (event.key !== 'Escape') return;
    document.querySelectorAll('details[open]').forEach((menu) => menu.removeAttribute('open'));
});
