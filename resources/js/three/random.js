/**
 * Small seeded pseudo-random generator (mulberry32). Scenes use it so object
 * placement is deterministic: the layout is designed once and stays put.
 *
 * @param {number} seed
 * @returns {() => number} A function returning floats in [0, 1).
 */
export function seededRandom(seed) {
    let state = seed >>> 0;

    return () => {
        state = (state + 0x6d2b79f5) >>> 0;
        let value = state;
        value = Math.imul(value ^ (value >>> 15), value | 1);
        value ^= value + Math.imul(value ^ (value >>> 7), value | 61);

        return ((value ^ (value >>> 14)) >>> 0) / 4294967296;
    };
}

/**
 * Float between `min` and `max` from the given generator.
 *
 * @param {() => number} random
 * @param {number} min
 * @param {number} max
 * @returns {number}
 */
export function between(random, min, max) {
    return min + (max - min) * random();
}
