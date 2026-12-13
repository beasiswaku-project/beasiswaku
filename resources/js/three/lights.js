import { DirectionalLight, HemisphereLight, PointLight } from 'three';
import { palette } from './palette';

/**
 * Warm studio lighting shared by the scenes: a cream sky/clay ground fill,
 * a key light from the upper left and an orange rim light from behind.
 *
 * @param {import('three').Scene} scene
 * @returns {{key: DirectionalLight, rim: PointLight}}
 */
export function addStudioLights(scene) {
    scene.add(new HemisphereLight(palette.paper, palette.clayDeep, 0.55));

    const key = new DirectionalLight(0xfff4ea, 1.4);
    key.position.set(-4, 6, 5);
    scene.add(key);

    const rim = new PointLight(palette.amber, 18, 20, 1.6);
    rim.position.set(3.5, 1.5, -4);
    scene.add(rim);

    return { key, rim };
}
