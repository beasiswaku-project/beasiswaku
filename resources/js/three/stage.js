import { ACESFilmicToneMapping, PerspectiveCamera, PMREMGenerator, Scene, SRGBColorSpace, Timer, WebGLRenderer } from 'three';
import { RoomEnvironment } from 'three/addons/environments/RoomEnvironment.js';

/**
 * Owns the renderer, camera and render loop for one scene container.
 *
 * A scene module only describes its objects (see ./scenes); the stage takes
 * care of sizing, pixel ratio, pausing while off-screen and cleaning up GPU
 * resources, so every scene behaves the same way.
 */
export class Stage {
    /**
     * @param {HTMLElement} container Element the canvas is appended to.
     * @param {{fov?: number, distance?: number, maxPixelRatio?: number}} [options]
     */
    constructor(container, options = {}) {
        this.container = container;
        this.maxPixelRatio = options.maxPixelRatio ?? 2;
        this.timer = new Timer();
        this.updaters = new Set();
        this.isRunning = false;
        this.frame = null;

        this.renderer = new WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'low-power' });
        this.renderer.outputColorSpace = SRGBColorSpace;
        this.renderer.toneMapping = ACESFilmicToneMapping;
        this.renderer.toneMappingExposure = 1.05;
        this.renderer.setClearColor(0x000000, 0);

        this.scene = new Scene();
        this.camera = new PerspectiveCamera(options.fov ?? 35, 1, 0.1, 100);
        this.camera.position.set(0, 0, options.distance ?? 10);

        const environment = new PMREMGenerator(this.renderer);
        this.environmentTexture = environment.fromScene(new RoomEnvironment(), 0.04).texture;
        this.scene.environment = this.environmentTexture;
        this.scene.environmentIntensity = 0.55;
        environment.dispose();

        container.appendChild(this.renderer.domElement);
        this.renderer.domElement.setAttribute('aria-hidden', 'true');

        this.resize();
        this.resizeObserver = new ResizeObserver(() => this.resize());
        this.resizeObserver.observe(container);

        this.visibilityObserver = new IntersectionObserver(([entry]) => {
            entry.isIntersecting ? this.start() : this.stop();
        });
        this.visibilityObserver.observe(container);

        this.handleVisibilityChange = () => (document.hidden ? this.stop() : this.start());
        document.addEventListener('visibilitychange', this.handleVisibilityChange);
    }

    /**
     * Register a callback that runs every frame with elapsed and delta seconds.
     *
     * @param {(elapsed: number, delta: number) => void} updater
     */
    onFrame(updater) {
        this.updaters.add(updater);
    }

    resize() {
        const { clientWidth: width, clientHeight: height } = this.container;

        if (!width || !height) {
            return;
        }

        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio, this.maxPixelRatio));
        this.renderer.setSize(width, height, false);
        this.camera.aspect = width / height;
        this.camera.updateProjectionMatrix();
        this.renderOnce();
    }

    start() {
        if (this.isRunning) {
            return;
        }

        this.isRunning = true;
        this.timer.reset();

        const loop = (timestamp) => {
            this.frame = requestAnimationFrame(loop);
            this.tick(timestamp);
        };

        this.frame = requestAnimationFrame(loop);
    }

    stop() {
        this.isRunning = false;
        cancelAnimationFrame(this.frame);
    }

    /**
     * @param {number} [timestamp] The requestAnimationFrame timestamp.
     */
    tick(timestamp) {
        this.timer.update(timestamp);
        const delta = Math.min(this.timer.getDelta(), 0.05);
        const elapsed = this.timer.getElapsed();

        this.updaters.forEach((update) => update(elapsed, delta));
        this.renderOnce();
    }

    renderOnce() {
        this.renderer.render(this.scene, this.camera);
    }

    dispose() {
        this.stop();
        this.resizeObserver.disconnect();
        this.visibilityObserver.disconnect();
        document.removeEventListener('visibilitychange', this.handleVisibilityChange);

        this.scene.traverse((object) => {
            object.geometry?.dispose();
            [object.material].flat().forEach((material) => {
                if (!material) {
                    return;
                }

                Object.values(material).forEach((value) => value?.isTexture && value.dispose());
                material.dispose();
            });
        });

        this.environmentTexture.dispose();
        this.timer.dispose();
        this.renderer.dispose();
        this.renderer.domElement.remove();
    }
}
