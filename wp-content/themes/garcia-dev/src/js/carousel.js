import EmblaCarousel from 'embla-carousel';

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.work-carousel').forEach((root) => {
        const viewport = root.querySelector('.work-carousel__viewport');
        const container = root.querySelector('.wp-block-post-template');
        const prevBtn = root.querySelector('.work-carousel__btn--prev');
        const nextBtn = root.querySelector('.work-carousel__btn--next');

        if (!viewport || !container) return;

        const embla = EmblaCarousel(viewport, {
            align: 'start',
            containScroll: 'trimSnaps',
            loop: false,
            skipSnaps: false,
            container,
            slides: 'li',
        });

        const sync = () => {
            prevBtn && (prevBtn.disabled = !embla.canScrollPrev());
            nextBtn && (nextBtn.disabled = !embla.canScrollNext());
        };

        prevBtn?.addEventListener('click', () => embla.scrollPrev());
        nextBtn?.addEventListener('click', () => embla.scrollNext());

        embla.on('init', sync);
        embla.on('select', sync);
        sync();
    });
});
