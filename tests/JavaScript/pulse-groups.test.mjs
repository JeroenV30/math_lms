import test from 'node:test';
import assert from 'node:assert/strict';
import { pulsePattern, schedulePulses } from '../../resources/js/visualisations/pulse-groups.js';

test('De maataccenten verschuiven zonder verandering van pulsduur of toonhoogte', () => {
    for (const group of [2, 3, 4]) {
        const pulses = pulsePattern(group);
        const starts = [], levels = [], tones = [];
        const context = {
            currentTime: 0,
            createOscillator() {
                const frequency = {};
                return {
                    frequency, connect: gain => gain,
                    start(at) { starts.push(at); tones.push(frequency.value); },
                    stop() {},
                };
            },
            createGain() {
                return {
                    gain: {
                        setValueAtTime() {},
                        linearRampToValueAtTime(value) { levels.push(value); },
                        exponentialRampToValueAtTime() {},
                    },
                    connect() {},
                };
            },
        };
        schedulePulses(context, pulses, 120);
        assert.equal(starts.length, 12);
        assert.equal(tones.every(f => f === 440), true);
        assert.equal(levels.filter(v => v === 0.13).length, 12 / group);
        starts.forEach((start, i) => {
            assert.equal(start, 0.06 + i * 0.5);
            assert.equal(levels[i], i % group === 0 ? 0.13 : 0.04);
        });
    }
});
