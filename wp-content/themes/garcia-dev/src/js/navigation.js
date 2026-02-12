document.addEventListener("DOMContentLoaded", () => {
    // Sticky navigation scroll state
    const updateScrolled = () => {
        document.body.classList.toggle("is-scrolled", window.scrollY > 0);
    };
    updateScrolled();

    window.addEventListener("scroll", updateScrolled, { passive: true });

    // Update navigation elements when actively viewing
    const sections = document.querySelectorAll("section[id]");
    const links = document.querySelectorAll("#site-nav a");

    if (sections.length && links.length) {
        const observer = new IntersectionObserver(
            (entries) => {
                const visible = entries
                    .filter(entry => entry.isIntersecting && entry.intersectionRatio >= 0.7);

                if (!visible.length) return;

                visible.sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top);

                const activeId = visible[0].target.id;

                links.forEach((link) => {
                    link.classList.toggle(
                        "is-active",
                        link.getAttribute("href") === `#${activeId}`
                    );
                });
            },
            {
                threshold: 0.7,
            }
        );

        sections.forEach((section) => observer.observe(section));
    }

});
