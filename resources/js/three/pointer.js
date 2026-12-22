/**
 * Tracks the pointer relative to an element as values in [-1, 1] and eases
 * towards them every frame, so scenes can lean towards the cursor smoothly
 * instead of snapping. On touch devices the target simply stays centred.
 */
export class SmoothPointer {
    /**
     * @param {HTMLElement} element The element whose box defines the [-1, 1] range.
     * @param {number} [easing] Fraction of the remaining distance covered per frame.
     */
    constructor(element, easing = 0.06) {
        this.element = element;
        this.easing = easing;
        this.target = { x: 0, y: 0 };
        this.current = { x: 0, y: 0 };
        this.handleMove = this.handleMove.bind(this);
        this.handleLeave = this.handleLeave.bind(this);

        window.addEventListener('pointermove', this.handleMove, { passive: true });
        document.documentElement.addEventListener('pointerleave', this.handleLeave);
    }

    /**
     * @param {PointerEvent} event
     */
    handleMove(event) {
        if (event.pointerType === 'touch') {
            return;
        }

        const box = this.element.getBoundingClientRect();
        const x = ((event.clientX - box.left) / box.width) * 2 - 1;
        const y = ((event.clientY - box.top) / box.height) * 2 - 1;

        this.target.x = Math.max(-1, Math.min(1, x));
        this.target.y = Math.max(-1, Math.min(1, y));
    }

    handleLeave() {
        this.target.x = 0;
        this.target.y = 0;
    }

    /**
     * Advance the eased position one frame and return it.
     *
     * @returns {{x: number, y: number}}
     */
    update() {
        this.current.x += (this.target.x - this.current.x) * this.easing;
        this.current.y += (this.target.y - this.current.y) * this.easing;

        return this.current;
    }

    dispose() {
        window.removeEventListener('pointermove', this.handleMove);
        document.documentElement.removeEventListener('pointerleave', this.handleLeave);
    }
}
