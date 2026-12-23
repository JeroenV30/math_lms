import test from 'node:test';
import assert from 'node:assert/strict';
import { lorenzCurve } from '../../resources/js/visualisations/lorenz-curve.js';

test('Hetzelfde totale inkomen kan gelijk of ongelijk verdeeld zijn', () => {
    const m = lorenzCurve();
    assert.deepEqual(m.shares, [10, 15, 20, 25, 30]);
    assert.deepEqual(m.cumulative, [0, 10, 25, 45, 70, 100]);
    assert.equal(m.coefficient, '0,20');
    m.gap = 0;
    assert.equal(m.gini, 0);
    assert.deepEqual(m.shares, [20, 20, 20, 20, 20]);
});

test('De oppervlakte geeft dezelfde Gini als alle onderlinge inkomensverschillen', () => {
    const m = lorenzCurve();
    for (m.gap = 0; m.gap <= 10; m.gap++) {
        const differences = m.shares.flatMap(a => m.shares.map(b => Math.abs(a - b)));
        assert.equal(differences.reduce((sum, d) => sum + d) / (2 * 5 * 100), m.gini);
        assert.equal(m.cumulative.at(-1), 100);
        assert.ok(m.shares.every(value => value >= 0));
        assert.ok(m.cumulative.every((s, i) => s <= i * 20));
    }
});
