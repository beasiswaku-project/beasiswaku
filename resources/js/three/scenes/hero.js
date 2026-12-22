import { Group, MathUtils } from 'three';
import { createBead, createBlobOrb, createBook, createCoin, createContactShadow, createDust, createMortarboard, createRing } from '../objects';
import { addStudioLights } from '../lights';
import { palette } from '../palette';
import { SmoothPointer } from '../pointer';
import { between, seededRandom } from '../random';

/**
 * Landing hero: a breathing blue orb wearing a graduation cap, circled by
 * books, coins and beads on tilted orbits, inside a field of soft blue dust.
 * The whole arrangement leans towards the pointer and drifts with scroll.
 *
 * @param {import('../stage').Stage} stage
 * @param {HTMLElement} container
 */
export default function heroScene(stage, container) {
    const random = seededRandom(10);
    const pointer = new SmoothPointer(container);
    const root = new Group();
    stage.scene.add(root);
    stage.camera.position.set(0, 0.4, 11);

    addStudioLights(stage.scene);

    const { mesh: orb, uniforms } = createBlobOrb({ radius: 1.55 });
    root.add(orb);

    const { group: cap, tassel } = createMortarboard();
    cap.position.set(0, 1.72, 0);
    cap.rotation.set(-0.12, 0.4, 0.08);
    cap.scale.setScalar(1.15);
    root.add(cap);

    const shadow = createContactShadow(4.5);
    shadow.position.y = -2.6;
    root.add(shadow);

    /**
     * Each orbit is a tilted ring with objects spaced along it. `speed` is in
     * radians per second; negative values orbit the other way.
     *
     * @type {Array<{radius: number, tilt: [number, number], speed: number, items: import('three').Object3D[]}>}
     */
    const orbits = [
        { radius: 2.7, tilt: [1.2, 0.2], speed: 0.28, items: [createBook(palette.blueDeep), createCoin(), createBead(0.16, palette.sky)] },
        { radius: 3.5, tilt: [1.35, -0.35], speed: -0.18, items: [createBook(palette.sky), createBead(0.22, palette.blueLight), createCoin(), createBook(palette.navy)] },
    ];

    const orbitGroups = orbits.map((orbit) => {
        const pivot = new Group();
        pivot.rotation.set(orbit.tilt[0], 0, orbit.tilt[1]);

        const ring = createRing(orbit.radius, palette.blueLight);
        pivot.add(ring);

        const spinner = new Group();
        pivot.add(spinner);

        orbit.items.forEach((item, index) => {
            const angle = (index / orbit.items.length) * Math.PI * 2;
            item.position.set(Math.cos(angle) * orbit.radius, Math.sin(angle) * orbit.radius, 0);
            item.rotation.set(between(random, 0, Math.PI), between(random, 0, Math.PI), 0);
            item.userData.spin = between(random, 0.4, 1.1);
            item.scale.setScalar(item.isMesh ? 1 : 0.62);
            spinner.add(item);
        });

        root.add(pivot);

        return { pivot, spinner, ...orbit };
    });

    const dust = createDust(random, { count: 320, inner: 3, outer: 7.5, size: 0.07 });
    stage.scene.add(dust);

    let scrollProgress = 0;
    const handleScroll = () => {
        const box = container.getBoundingClientRect();
        scrollProgress = MathUtils.clamp(-box.top / Math.max(box.height, 1), 0, 1);
    };
    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();

    stage.onFrame((elapsed, delta) => {
        const { x, y } = pointer.update();

        uniforms.time.value = elapsed;

        root.rotation.y = MathUtils.lerp(root.rotation.y, x * 0.45 + scrollProgress * 0.8, 0.08);
        root.rotation.x = MathUtils.lerp(root.rotation.x, y * 0.25, 0.08);
        root.position.y = Math.sin(elapsed * 0.8) * 0.12 - scrollProgress * 1.2;

        cap.rotation.z = 0.08 + Math.sin(elapsed * 1.2) * 0.05;
        tassel.rotation.x = Math.sin(elapsed * 1.7) * 0.25;

        orbitGroups.forEach((orbit) => {
            orbit.spinner.rotation.z += orbit.speed * delta;
            orbit.spinner.children.forEach((item) => {
                item.rotation.x += item.userData.spin * delta;
                item.rotation.y += item.userData.spin * 0.6 * delta;
            });
        });

        dust.rotation.y = elapsed * 0.03;
        dust.rotation.x = Math.sin(elapsed * 0.1) * 0.05;
    });

    return () => {
        pointer.dispose();
        window.removeEventListener('scroll', handleScroll);
    };
}
