export function readingOrder({ events, order } = {}) {
    const scenes = String(events ?? '').split('|').map(s => s.trim());
    const sequence = String(order ?? '').split(';').map(n => Number(n) - 1);
    if (scenes.length < 2 || scenes.some(s => !s) || sequence.length !== scenes.length ||
        new Set(sequence).size !== scenes.length ||
        sequence.some(i => !Number.isInteger(i) || i < 0 || i >= scenes.length)) {
        return { valid: false };
    }

    return {
        valid: true,
        narrative: true,
        count: 1,
        total: scenes.length,
        get visible() {
            const lines = this.narrative ? sequence.map(i => scenes[i]) : scenes;
            return lines.slice(0, this.count);
        },
        advance(step) {
            this.count = Math.min(this.total, Math.max(1, this.count + step));
        },
    };
}
