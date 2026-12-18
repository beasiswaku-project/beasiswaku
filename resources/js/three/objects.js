import {
    AdditiveBlending,
    BoxGeometry,
    BufferAttribute,
    BufferGeometry,
    CanvasTexture,
    CylinderGeometry,
    Group,
    IcosahedronGeometry,
    Mesh,
    MeshPhysicalMaterial,
    MeshStandardMaterial,
    PlaneGeometry,
    Points,
    PointsMaterial,
    SphereGeometry,
    TorusGeometry,
} from 'three';
import { palette, pickColour } from './palette';
import { between } from './random';

/**
 * Glossy material with a clear coat, the "ceramic" look used by most
 * hero objects.
 *
 * @param {number} colour
 * @param {Partial<import('three').MeshPhysicalMaterialParameters>} [overrides]
 * @returns {MeshPhysicalMaterial}
 */
export function ceramic(colour, overrides = {}) {
    return new MeshPhysicalMaterial({
        color: colour,
        roughness: 0.35,
        metalness: 0.05,
        clearcoat: 1,
        clearcoatRoughness: 0.18,
        ...overrides,
    });
}

/**
 * A soft, breathing blob: an icosphere whose vertices are pushed along their
 * normals by layered sine waves in the vertex shader. `uniforms.time` must be
 * advanced every frame for it to move.
 *
 * @param {{radius?: number, colour?: number, amplitude?: number}} [options]
 * @returns {{mesh: Mesh, uniforms: {time: {value: number}, amplitude: {value: number}}}}
 */
export function createBlobOrb({ radius = 1.6, colour = palette.blue, amplitude = 0.08 } = {}) {
    const uniforms = { time: { value: 0 }, amplitude: { value: amplitude } };
    const material = ceramic(colour, { roughness: 0.3 });

    material.onBeforeCompile = (shader) => {
        shader.uniforms.uTime = uniforms.time;
        shader.uniforms.uAmplitude = uniforms.amplitude;
        shader.vertexShader = shader.vertexShader
            .replace(
                '#include <common>',
                `#include <common>
                uniform float uTime;
                uniform float uAmplitude;

                float blobWave(vec3 p) {
                    return sin(p.x * 2.1 + uTime * 0.9) * sin(p.y * 2.7 + uTime * 1.1) * sin(p.z * 1.9 + uTime * 0.7)
                        + 0.5 * sin(p.x * 4.3 - uTime * 1.3) * sin(p.z * 3.7 + uTime);
                }`,
            )
            .replace('#include <begin_vertex>', 'vec3 transformed = position + normal * blobWave(position) * uAmplitude;');
    };

    const mesh = new Mesh(new IcosahedronGeometry(radius, 24), material);

    return { mesh, uniforms };
}

/**
 * A graduation cap (mortarboard) built from primitives: skull cap, flat
 * board, button and a hanging tassel that can swing.
 *
 * @returns {{group: Group, tassel: Group}}
 */
export function createMortarboard() {
    const group = new Group();
    const dark = ceramic(palette.ink, { roughness: 0.5, clearcoat: 0.4 });
    const accent = ceramic(palette.ice, { metalness: 0.6, roughness: 0.3 });

    const cap = new Mesh(new CylinderGeometry(0.55, 0.62, 0.45, 48, 1, true), dark);
    cap.position.y = -0.22;
    group.add(cap);

    const board = new Mesh(new BoxGeometry(1.7, 0.08, 1.7), dark);
    board.rotation.y = Math.PI / 4;
    group.add(board);

    const button = new Mesh(new CylinderGeometry(0.09, 0.09, 0.06, 24), accent);
    button.position.y = 0.07;
    group.add(button);

    const tassel = new Group();
    tassel.position.set(0, 0.06, 0);

    const cord = new Mesh(new CylinderGeometry(0.018, 0.018, 0.85, 8), accent);
    cord.rotation.z = Math.PI / 2;
    cord.position.x = 0.42;
    tassel.add(cord);

    const drop = new Mesh(new CylinderGeometry(0.018, 0.018, 0.55, 8), accent);
    drop.position.set(0.84, -0.27, 0);
    tassel.add(drop);

    const fringe = new Mesh(new CylinderGeometry(0.03, 0.09, 0.26, 16), accent);
    fringe.position.set(0.84, -0.62, 0);
    tassel.add(fringe);

    group.add(tassel);

    return { group, tassel };
}

/**
 * A closed hardcover book: two covers, a spine and a white page block.
 *
 * @param {number} colour Cover colour.
 * @returns {Group}
 */
export function createBook(colour) {
    const group = new Group();
    const cover = ceramic(colour, { roughness: 0.45, clearcoat: 0.6 });
    const pages = new MeshStandardMaterial({ color: palette.paper, roughness: 0.9 });

    const width = 1.1;
    const depth = 0.8;
    const coverThickness = 0.05;
    const pageThickness = 0.22;

    const back = new Mesh(new BoxGeometry(width, coverThickness, depth), cover);
    back.position.y = -(pageThickness + coverThickness) / 2;
    group.add(back);

    const front = back.clone();
    front.position.y = (pageThickness + coverThickness) / 2;
    group.add(front);

    const spine = new Mesh(new BoxGeometry(coverThickness, pageThickness + coverThickness * 2, depth), cover);
    spine.position.x = -width / 2;
    group.add(spine);

    const block = new Mesh(new BoxGeometry(width - 0.06, pageThickness, depth - 0.06), pages);
    block.position.x = 0.02;
    group.add(block);

    return group;
}

/**
 * A pale coin with a raised rim, a nod to the financial side of a scholarship.
 *
 * @returns {Group}
 */
export function createCoin() {
    const group = new Group();
    const accent = ceramic(palette.ice, { metalness: 0.75, roughness: 0.25 });

    const body = new Mesh(new CylinderGeometry(0.45, 0.45, 0.1, 48), accent);
    body.rotation.x = Math.PI / 2;
    group.add(body);

    const rim = new Mesh(new TorusGeometry(0.45, 0.035, 12, 48), accent);
    group.add(rim);

    return group;
}

/**
 * A flat ring that orbits an object, drawn as a thin torus.
 *
 * @param {number} radius
 * @param {number} colour
 * @returns {Mesh}
 */
export function createRing(radius, colour) {
    return new Mesh(new TorusGeometry(radius, 0.02, 12, 160), ceramic(colour, { roughness: 0.2, metalness: 0.3 }));
}

/**
 * A small glossy sphere, used as a floating "bead" accent.
 *
 * @param {number} radius
 * @param {number} colour
 * @returns {Mesh}
 */
export function createBead(radius, colour) {
    return new Mesh(new SphereGeometry(radius, 32, 32), ceramic(colour));
}

/**
 * A cloud of soft additive particles scattered in a spherical shell.
 *
 * @param {() => number} random Seeded generator from ./random.
 * @param {{count?: number, inner?: number, outer?: number, size?: number, colours?: number[]}} [options]
 * @returns {Points}
 */
export function createDust(random, { count = 260, inner = 2.5, outer = 6, size = 0.06, colours = [palette.blue, palette.sky, palette.blueLight] } = {}) {
    const positions = new Float32Array(count * 3);
    const colourValues = new Float32Array(count * 3);
    const tint = new MeshStandardMaterial();

    for (let index = 0; index < count; index++) {
        const radius = between(random, inner, outer);
        const theta = random() * Math.PI * 2;
        const phi = Math.acos(between(random, -1, 1));

        positions[index * 3] = radius * Math.sin(phi) * Math.cos(theta);
        positions[index * 3 + 1] = radius * Math.cos(phi) * 0.7;
        positions[index * 3 + 2] = radius * Math.sin(phi) * Math.sin(theta);

        tint.color.setHex(pickColour(colours, index));
        colourValues[index * 3] = tint.color.r;
        colourValues[index * 3 + 1] = tint.color.g;
        colourValues[index * 3 + 2] = tint.color.b;
    }

    tint.dispose();

    const geometry = new BufferGeometry();
    geometry.setAttribute('position', new BufferAttribute(positions, 3));
    geometry.setAttribute('color', new BufferAttribute(colourValues, 3));

    return new Points(
        geometry,
        new PointsMaterial({
            size,
            map: createSoftDotTexture(),
            vertexColors: true,
            transparent: true,
            opacity: 0.85,
            depthWrite: false,
            blending: AdditiveBlending,
            sizeAttenuation: true,
        }),
    );
}

/**
 * A blurred contact shadow on a plane under the hero object. Cheaper and
 * softer than real shadow maps.
 *
 * @param {number} size
 * @returns {Mesh}
 */
export function createContactShadow(size = 4) {
    const canvas = document.createElement('canvas');
    canvas.width = canvas.height = 128;
    const context = canvas.getContext('2d');
    const gradient = context.createRadialGradient(64, 64, 0, 64, 64, 64);
    gradient.addColorStop(0, 'rgba(49, 88, 159, 0.35)');
    gradient.addColorStop(1, 'rgba(49, 88, 159, 0)');
    context.fillStyle = gradient;
    context.fillRect(0, 0, 128, 128);

    const shadow = new Mesh(
        new PlaneGeometry(size, size),
        new MeshStandardMaterial({ map: new CanvasTexture(canvas), transparent: true, depthWrite: false }),
    );
    shadow.rotation.x = -Math.PI / 2;

    return shadow;
}

/**
 * A round, feathered sprite so particles render as dots instead of squares.
 *
 * @returns {CanvasTexture}
 */
function createSoftDotTexture() {
    const canvas = document.createElement('canvas');
    canvas.width = canvas.height = 64;
    const context = canvas.getContext('2d');
    const gradient = context.createRadialGradient(32, 32, 0, 32, 32, 32);
    gradient.addColorStop(0, 'rgba(255, 255, 255, 1)');
    gradient.addColorStop(0.4, 'rgba(255, 255, 255, 0.6)');
    gradient.addColorStop(1, 'rgba(255, 255, 255, 0)');
    context.fillStyle = gradient;
    context.fillRect(0, 0, 64, 64);

    return new CanvasTexture(canvas);
}
