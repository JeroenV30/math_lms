import test from 'node:test';
import assert from 'node:assert/strict';
import { voicePattern, scheduleVoices } from '../../resources/js/visualisations/voice-entries.js';

test('De lage stem volgt dezelfde melodie, een octaaf lager en desgewenst twee tellen later', () => {
    const solo = voicePattern('solo').map(n => n.high);
    for (const mode of ['solo', 'together', 'later']) {
        const pattern = voicePattern(mode);
        assert.equal(pattern.length, mode === 'later' ? 10 : 8);
        assert.deepEqual(pattern.map(n => n.high).filter(Boolean), solo);
        assert.deepEqual(pattern.map(n => n.low).filter(Boolean), mode === 'solo' ? [] : solo);
        const tones = [];
        const context = {
            currentTime: 1,
            createOscillator() {
                const frequency = {};
                return { frequency, connect: gain => gain,
                    start(at) { tones.push([at, frequency.value]); },
                    stop(at) { assert.equal(at, tones.at(-1)[0] + 0.5); },
                };
            },
            createGain: () => ({ gain: { setValueAtTime() {}, linearRampToValueAtTime() {} }, connect() {} }),
        };
        const { length, interval, start } = scheduleVoices(context, pattern);
        assert.equal(length, pattern.length);
        assert.equal(interval, 0.5);
        const high = tones.filter(([, hz]) => hz > 250);
        const low = tones.filter(([, hz]) => hz <= 250);
        assert.equal(high.length, 8);
        assert.equal(low.length, mode === 'solo' ? 0 : 8);
        high.forEach(([at], i) => assert.equal(at, start + i * interval));
        low.forEach(([at, hz], i) => {
            assert.equal(at, start + i * interval + (mode === 'later' ? 1 : 0));
            assert.ok(Math.abs(2 * hz - high[i][1]) < 1e-8);
        });
    }
});
