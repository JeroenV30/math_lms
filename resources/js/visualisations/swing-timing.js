import { audioPlayer, scheduleClick } from './audio-player.js';

// Acht tellen op 100 bpm. Verplaats alleen de tweede aanslag van elk paar.
export function swingPattern(division) {
    return Array.from({ length: 8 }, (_, beat) => [600 * beat, 600 * beat + division]);
}

export function scheduleSwing(context, pattern) {
    const start = context.currentTime + 0.06;
    for (const pair of pattern) {
        for (const [i, offset] of pair.entries()) {
            scheduleClick(context, start + offset / 1000, i === 0 ? 0.12 : 0.07);
        }
    }
    return { start, interval: 0.6, length: pattern.length };
}

export function swingTiming() {
    return {
        division: 300,
        ...audioPlayer(function (context) {
            return scheduleSwing(context, swingPattern(this.division));
        }),
    };
}
