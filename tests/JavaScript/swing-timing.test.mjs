import test from 'node:test';
import assert from 'node:assert/strict';
import { scheduleSwing, swingPattern } from '../../resources/js/visualisations/swing-timing.js';

test('Alleen de tweede aanslag verschuift bij een ongelijke onderverdeling van de tel', () => {
    for (const [ms, ratio] of [[300, 1], [360, 1.5], [400, 2]]) {
        const times = [];
        const { start, interval, length } = scheduleSwing({
            currentTime: 3,
            createOscillator: () => ({ frequency: {}, connect: gain => gain, start: at => times.push(at), stop() {} }),
            createGain: () => ({
                gain: { setValueAtTime() {}, linearRampToValueAtTime() {}, exponentialRampToValueAtTime() {} },
                connect() {},
            }),
        }, swingPattern(ms));
        assert.equal(interval, 0.6);
        assert.equal(length, 8);
        assert.equal(times.length, 16);
        const offsets = times.map(t => Math.round((t - start) * 1000));
        for (let i = 0; i < length; i++) {
            const [a, b] = offsets.slice(2 * i, 2 * i + 2);
            assert.equal(a, 600 * i);
            assert.equal((b - a) / (600 + a - b), ratio);
        }
    }
});
