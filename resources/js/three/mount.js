/**
 * Mounts WebGL scenes into elements marked `data-scene="<name>"`.
 *
 * three.js is large, so it is only downloaded when a page actually contains a
 * scene, and only once that scene is close to the viewport. Visitors who ask
 * for reduced motion, or whose browser has no WebGL, keep the static
 * fallback markup instead.
 */
const scenes = {
    hero: () => import('./scenes/hero'),
    ambient: () => import('./scenes/ambient'),
};

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/**
 * @returns {boolean}
 */
function supportsWebGL() {
    try {
        const canvas = document.createElement('canvas');

        return Boolean(window.WebGL2RenderingContext && canvas.getContext('webgl2'));
    } catch {
        return false;
    }
}

/**
 * Build the stage and scene for one container.
 *
 * @param {HTMLElement} container
 */
async function mountScene(container) {
    const loadScene = scenes[container.dataset.scene];

    if (!loadScene || container.dataset.sceneMounted) {
        return;
    }

    container.dataset.sceneMounted = 'true';

    const [{ Stage }, { default: buildScene }] = await Promise.all([import('./stage'), loadScene()]);
    const stage = new Stage(container, {
        distance: Number(container.dataset.sceneDistance ?? 10),
        maxPixelRatio: window.innerWidth < 768 ? 1.5 : 2,
    });
    const cleanup = buildScene(stage, container);

    stage.renderOnce();
    container.classList.add('is-ready');

    window.addEventListener(
        'pagehide',
        () => {
            cleanup?.();
            stage.dispose();
        },
        { once: true },
    );
}

export function setupScenes() {
    const containers = document.querySelectorAll('[data-scene]');

    if (!containers.length || prefersReducedMotion || !supportsWebGL()) {
        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    observer.unobserve(entry.target);
                    mountScene(entry.target).catch((error) => console.warn('3D scene failed to load', error));
                }
            });
        },
        { rootMargin: '200px' },
    );

    containers.forEach((container) => observer.observe(container));
}
