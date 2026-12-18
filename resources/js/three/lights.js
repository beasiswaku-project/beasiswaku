import { DirectionalLight, HemisphereLight, PointLight } from 'three';
import { palette } from './palette';

/**
 * Soft studio lighting shared by the scenes: a white sky/blue ground fill,
 * a key light from the upper left and a pale blue rim light from behind.
 *
 * @param {import('three').Scene} scene
 * @returns {{key: DirectionalLight, rim: PointLight}}
 */
export function addStudioLights(scene) {
    scene.add(new HemisphereLight(palette.paper, palette.blueDeep, 0.55));

    const key = new DirectionalLight(0xffffff, 1.4);
    key.position.set(-4, 6, 5);
    scene.add(key);

    const rim = new PointLight(palette.sky, 18, 20, 1.6);
    rim.position.set(3.5, 1.5, -4);
    scene.add(rim);

    return { key, rim };
}
