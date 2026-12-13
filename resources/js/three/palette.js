/**
 * Colours shared by every WebGL scene. They mirror the clay palette declared
 * in resources/css/app.css so the 3D objects and the HTML around them match.
 */
export const palette = {
    clay: 0xd97757,
    clayLight: 0xeca88b,
    clayDeep: 0xa14a2d,
    rust: 0x843a26,
    amber: 0xe3a457,
    sand: 0xe5dbc4,
    cream: 0xf0eee6,
    paper: 0xfaf9f5,
    ink: 0x1f1a17,
    gold: 0xf2b84b,
};

/**
 * Pick a colour from a list in a stable, repeatable way so a scene looks the
 * same on every reload instead of reshuffling its objects.
 *
 * @param {number[]} colours
 * @param {number} index
 * @returns {number}
 */
export function pickColour(colours, index) {
    return colours[index % colours.length];
}
