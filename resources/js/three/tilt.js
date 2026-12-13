/**
 * Pointer-driven 3D tilt for elements marked `data-tilt`.
 *
 * The element leans towards the cursor (up to `data-tilt-max` degrees,
 * default 8) and a soft glare follows the pointer. Styling lives in
 * resources/css/app.css; this file only writes CSS custom properties, so the
 * effect costs nothing on touch screens or with reduced motion.
 */
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const hasFinePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

/**
 * @param {HTMLElement} element
 */
function attachTilt(element) {
    const maxTilt = Number(element.dataset.tiltMax ?? 8);
    let frame = null;

    const reset = () => {
        cancelAnimationFrame(frame);
        element.classList.remove('is-tilting');
        element.style.setProperty('--tilt-x', '0deg');
        element.style.setProperty('--tilt-y', '0deg');
        element.style.setProperty('--glare-opacity', '0');
    };

    element.addEventListener('pointermove', (event) => {
        cancelAnimationFrame(frame);

        frame = requestAnimationFrame(() => {
            const box = element.getBoundingClientRect();
            const x = (event.clientX - box.left) / box.width;
            const y = (event.clientY - box.top) / box.height;

            element.classList.add('is-tilting');
            element.style.setProperty('--tilt-x', `${((0.5 - y) * maxTilt * 2).toFixed(2)}deg`);
            element.style.setProperty('--tilt-y', `${((x - 0.5) * maxTilt * 2).toFixed(2)}deg`);
            element.style.setProperty('--glare-x', `${(x * 100).toFixed(1)}%`);
            element.style.setProperty('--glare-y', `${(y * 100).toFixed(1)}%`);
            element.style.setProperty('--glare-opacity', '1');
        });
    });

    element.addEventListener('pointerleave', reset);
    element.addEventListener('blur', reset, true);
}

export function setupTilt() {
    if (prefersReducedMotion || !hasFinePointer) {
        return;
    }

    document.querySelectorAll('[data-tilt]').forEach(attachTilt);
}
