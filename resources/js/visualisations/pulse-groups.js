import { audioPlayer } from './audio-player.js';

export function pulsePattern(group) {
    return Array.from({ length: 12 }, (_, i) => ({
        index: i,
        accent: i % group === 0,
        number: i % group + 1,
    }));
}

// Eén korte toon per puls. Alleen de amplitude verschilt bij de accenten.
export function schedulePulses(context, pattern, tempo) {
    const start = context.currentTime + 0.06;
    const interval = 60 / tempo;
    for (const { index, accent } of pattern) {
        const at = start + index * interval;
        const sound = context.createOscillator();
        const level = context.createGain();
        sound.frequency.value = 440;
        level.gain.setValueAtTime(0, at);
        level.gain.linearRampToValueAtTime(accent ? 0.13 : 0.04, at + 0.005);
        level.gain.exponentialRampToValueAtTime(0.0001, at + 0.14);
        sound.connect(level).connect(context.destination);
        sound.start(at);
        sound.stop(at + 0.15);
    }
    return { start, interval, length: pattern.length };
}

export function pulseGroups() {
    return {
        group: 3,
        tempo: 120,
        get pattern() { return pulsePattern(this.group); },
        ...audioPlayer(function (context) {
            return schedulePulses(context, this.pattern, this.tempo);
        }),
    };
}
