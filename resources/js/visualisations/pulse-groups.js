import { audioPlayer, scheduleClick } from './audio-player.js';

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
        scheduleClick(context, start + index * interval, accent ? 0.13 : 0.04);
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
