import { Group, MathUtils, Mesh, OctahedronGeometry, TorusKnotGeometry } from 'three';
import { ceramic, createBead, createBook, createCoin, createDust, createRing } from '../objects';
import { addStudioLights } from '../lights';
import { palette, pickColour } from '../palette';
import { SmoothPointer } from '../pointer';
import { between, seededRandom } from '../random';

/**
 * Quieter backdrop scene for side panels and call-to-action banners: a slowly
 * turning torus knot surrounded by floating study objects. The container can
 * pass `data-scene-seed` to get a different (but stable) arrangement.
 *
 * @param {import('../stage').Stage} stage
 * @param {HTMLElement} container
 */
export default function ambientScene(stage, container) {
    const random = seededRandom(Number(container.dataset.sceneSeed ?? 7));
    const pointer = new SmoothPointer(container, 0.04);
    const root = new Group();
    stage.scene.add(root);
    stage.camera.position.set(0, 0, 12);

    addStudioLights(stage.scene);

    const centrepiece = new Mesh(new TorusKnotGeometry(1.1, 0.34, 220, 32, 2, 3), ceramic(palette.clay, { roughness: 0.25 }));
    root.add(centrepiece);

    const halo = createRing(2.2, palette.clayLight);
    halo.rotation.x = Math.PI / 2.4;
    root.add(halo);

    const colours = [palette.clayDeep, palette.amber, palette.rust, palette.clayLight];
    const factories = [
        (index) => createBook(pickColour(colours, index)),
        () => createCoin(),
        (index) => createBead(between(random, 0.12, 0.3), pickColour(colours, index)),
        (index) => new Mesh(new OctahedronGeometry(0.28), ceramic(pickColour(colours, index + 1))),
    ];

    const floaters = Array.from({ length: 11 }, (_, index) => {
        const object = factories[index % factories.length](index);
        const angle = (index / 11) * Math.PI * 2;
        const radius = between(random, 3, 5.2);

        object.position.set(Math.cos(angle) * radius, between(random, -2.6, 2.6), Math.sin(angle) * radius * 0.6 - 1);
        object.scale.setScalar(between(random, 0.5, 0.85));
        object.userData = {
            baseY: object.position.y,
            phase: random() * Math.PI * 2,
            spin: between(random, 0.2, 0.7),
        };
        root.add(object);

        return object;
    });

    const dust = createDust(random, { count: 160, inner: 2, outer: 8, size: 0.05 });
    stage.scene.add(dust);

    stage.onFrame((elapsed, delta) => {
        const { x, y } = pointer.update();

        centrepiece.rotation.x += delta * 0.18;
        centrepiece.rotation.y += delta * 0.24;
        halo.rotation.z += delta * 0.1;

        root.rotation.y = MathUtils.lerp(root.rotation.y, x * 0.35, 0.06);
        root.rotation.x = MathUtils.lerp(root.rotation.x, y * 0.2, 0.06);

        floaters.forEach((object) => {
            const { baseY, phase, spin } = object.userData;
            object.position.y = baseY + Math.sin(elapsed * 0.7 + phase) * 0.25;
            object.rotation.x += spin * delta;
            object.rotation.y += spin * 0.7 * delta;
        });

        dust.rotation.y = -elapsed * 0.02;
    });

    return () => pointer.dispose();
}
