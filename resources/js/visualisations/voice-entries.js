import { audioPlayer } from './audio-player.js';

// Eigen luistervoorbeeld. Eén stap duurt een halve seconde.
const motif = ['C', 'D', 'E', 'F', 'G', 'D', 'E', 'G'];
const semitones = { C: 0, D: 2, E: 4, F: 5, G: 7 };

export function voicePattern(mode) {
    const delay = mode === 'later' ? 2 : 0;
    return Array.from({ length: motif.length + delay }, (_, index) => ({
        high: motif[index] ?? null,
        low: mode === 'solo' ? null : motif[index - delay] ?? null,
    }));
}

export function scheduleVoices(context, pattern) {
    const interval = 0.5;
    const start = context.currentTime + 0.06;
    for (const [index, notes] of pattern.entries()) {
        const at = start + index * interval;
        for (const voice of ['high', 'low']) {
            const note = notes[voice];
            if (!note) continue;
            const tone = context.createOscillator();
            const volume = context.createGain();
            const midi = (voice === 'high' ? 60 : 48) + semitones[note];
            tone.frequency.value = 440 * 2 ** ((midi - 69) / 12);
            volume.gain.setValueAtTime(0, at);
            volume.gain.linearRampToValueAtTime(0.09, at + 0.025);
            volume.gain.linearRampToValueAtTime(0.06, at + 0.37);
            volume.gain.linearRampToValueAtTime(0, at + 0.47);
            tone.connect(volume).connect(context.destination);
            tone.start(at);
            tone.stop(at + interval);
        }
    }
    return { start, interval, length: pattern.length };
}

export function voiceEntries() {
    return {
        mode: 'solo',
        get pattern() { return voicePattern(this.mode); },
        ...audioPlayer(function (context) {
            return scheduleVoices(context, this.pattern);
        }),
    };
}
