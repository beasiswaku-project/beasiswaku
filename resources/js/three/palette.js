/**
 * Colours shared by every WebGL scene. They mirror the blue palette declared
 * in resources/css/app.css so the 3D objects and the HTML around them match.
 */
export const palette = {
    blue: 0x7ba6e8,
    blueLight: 0xcfe0fa,
    blueDeep: 0x5487d9,
    navy: 0x3c6bc0,
    sky: 0xa8c6f3,
    paper: 0xf8fbff,
    ink: 0x2b4a82,
    ice: 0xe7f0fd,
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
