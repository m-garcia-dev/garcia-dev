document.addEventListener('DOMContentLoaded', () => {
    const BASE_DELAY = 120;
    const STAGGER = 60;

    const OBSERVER_OPTIONS = {
        rootMargin: '0px 0px -15% 0px',
        threshold: 0
    };

    const groups = document.querySelectorAll('.gd-anim-group');
    const allAnim = document.querySelectorAll('.gd-anim');

    const groupedChildren = new Set();
    groups.forEach(group => {
        group.querySelectorAll('.gd-anim').forEach(el => groupedChildren.add(el));
    });

    const soloElements = Array.from(allAnim).filter(el => !groupedChildren.has(el));

    const showElement = (el, delayMs) => {
        if (el.classList.contains('is-in')) return;

        if (delayMs != null) {
            el.style.setProperty('--gd-delay', `${delayMs}ms`);
        } else if (!el.style.getPropertyValue('--gd-delay')) {
            el.style.setProperty('--gd-delay', `${BASE_DELAY}ms`);
        }

        el.classList.add('is-in');
    };

    const groupObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            const children = entry.target.querySelectorAll('.gd-anim');
            children.forEach((child, index) => {
                showElement(child, BASE_DELAY + (index * STAGGER));
            });
            groupObserver.unobserve(entry.target);
        });
    }, OBSERVER_OPTIONS);

    const soloObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (!entry.isIntersecting) return;
            showElement(entry.target);
            soloObserver.unobserve(entry.target);
        });
    }, OBSERVER_OPTIONS);

    groups.forEach(group => groupObserver.observe(group));
    soloElements.forEach(el => soloObserver.observe(el));

    // Fix for LCP Issues on loading for Hero section only
    const heroElements = document.querySelectorAll('#about .gd-anim');

    heroElements.forEach((el, index) => {
        // We use requestAnimationFrame simply to ensure the 
        // "transparent" state is painted before the "color" state triggers.
        requestAnimationFrame(() => {
            showElement(el, 50 + (index * 60));
        });
    });
});