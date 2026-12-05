/**
 * Landing page interactions: reveal-on-scroll, animated counters, and
 * closing the mobile menu after a link is chosen. Every effect is optional,
 * so the page stays fully readable without JavaScript.
 */
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/**
 * Fade and pop elements marked with `data-reveal` in once they enter the viewport.
 */
function setupReveal() {
    const elements = document.querySelectorAll('[data-reveal]');

    if (!elements.length) {
        return;
    }

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
        elements.forEach((element) => element.classList.add('is-revealed'));
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-revealed');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.15, rootMargin: '0px 0px -40px 0px' },
    );

    elements.forEach((element) => observer.observe(element));
}

/**
 * Count numbers marked with `data-count` up from zero when they become visible.
 */
function setupCounters() {
    const counters = document.querySelectorAll('[data-count]');

    if (!counters.length || prefersReducedMotion || !('IntersectionObserver' in window)) {
        return;
    }

    const format = new Intl.NumberFormat('id-ID');

    const animate = (element) => {
        const target = Number(element.dataset.count);
        const duration = 1400;
        const start = performance.now();

        const tick = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);

            element.textContent = format.format(Math.round(target * eased));

            if (progress < 1) {
                requestAnimationFrame(tick);
            }
        };

        requestAnimationFrame(tick);
    };

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animate(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.6 },
    );

    counters.forEach((counter) => observer.observe(counter));
}

/**
 * Close the mobile <details> menu once one of its links is clicked.
 */
function setupMobileMenu() {
    document.querySelectorAll('header details').forEach((menu) => {
        menu.addEventListener('click', (event) => {
            if (event.target.closest('a')) {
                menu.removeAttribute('open');
            }
        });
    });
}

setupReveal();
setupCounters();
setupMobileMenu();
