export function soundPairs({ words } = {}) {
    // De les bepaalt de segmentgrenzen, ook als één foneem meerdere tekens telt.
    const entries = String(words ?? '').split('|').map(item => {
        const [word, ...sounds] = item.trim().normalize('NFC').split(/\s+/);
        return { word, sounds };
    });
    const length = entries[0].sounds.length;
    if (!length || entries.length < 2 || new Set(entries.map(e => e.word)).size !== entries.length ||
        entries.some(e => e.sounds.length !== length)) return { valid: false };

    return {
        valid: true,
        entries,
        focus: 0,
        picks: [],
        revealed: false,
        get reference() { return this.entries[this.focus]; },
        get candidates() {
            const base = this.reference;
            return this.entries.filter(e => e.word !== base.word).map(e => {
                const changes = e.sounds.flatMap((s, i) => s === base.sounds[i] ? [] : [i]);
                return { ...e, changes, pair: changes.length === 1 };
            });
        },
        get score() {
            return this.candidates.filter(e => this.picks.includes(e.word) === e.pair).length;
        },
        restart() {
            this.revealed = false;
            this.picks = [];
        },
    };
}
