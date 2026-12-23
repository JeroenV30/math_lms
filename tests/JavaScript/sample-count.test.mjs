import test from 'node:test';
import assert from 'node:assert/strict';
import { sampleCount } from '../../resources/js/visualisations/sample-count.js';

test('Vier onafhankelijke trekkingen met kans 1/4 leveren niet altijd één succes', () => {
    const m = sampleCount();
    assert.equal(m.probability, 4 * 0.25 * 0.75 ** 3);
    assert.equal(m.percent(m.probability), '42,19%');
    const x = m.selectedX;
    m.setSize(64);
    assert.equal(m.k, 16);
    assert.equal(m.selectedX, x);
    m.k = 64;
    assert.equal(m.percent(m.probability), '< 0,01%');
});

test('De kansen tellen op tot één en de spreiding van de fractie daalt met n', () => {
    for (const chance of [0.25, 0.5, 0.75]) {
        const m = sampleCount({ chance });
        for (const n of [4, 16, 64]) {
            m.setSize(n);
            const sum = f => m.probabilities.reduce((s, p, k) => s + p * f(k), 0);
            assert.ok(Math.abs(sum(() => 1) - 1) < 1e-12);
            assert.ok(Math.abs(sum(k => k) - n * chance) < 1e-12);
            assert.ok(Math.abs(sum(k => (k / n - chance) ** 2) - chance * (1 - chance) / n) < 1e-12);
            assert.equal(m.bars.match(/<rect/g).length, n + 1);
        }
    }
    assert.equal(sampleCount({ chance: '0' }).valid, false);
});
