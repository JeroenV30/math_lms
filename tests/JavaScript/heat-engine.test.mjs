import test from 'node:test';
import assert from 'node:assert/strict';
import { heatEngine } from '../../resources/js/visualisations/heat-engine.js';

test('Carnotgrens en energiebalans kloppen voor alle temperatuurparen', () => {
    const m = heatEngine();
    for (let hot = 500; hot <= 1000; hot += 10) {
        for (let cold = 250; cold <= 450; cold += 10) {
            Object.assign(m, { hot, cold });
            assert.ok(Math.abs(m.maxWork + m.minHeat - m.input) < 1e-9);
            assert.ok(Math.abs(m.minHeat / m.input - cold / hot) < 1e-12);
            assert.ok(m.maxWork > 0 && m.maxWork < m.input);
        }
    }
});

test('Onder, op en boven de grens bij zowel ronde als gebroken uitkomsten', () => {
    const m = heatEngine();
    assert.equal(m.comparison, -1);
    m.requested = 500;
    assert.equal(m.comparison, 0);
    m.hot = 550;
    assert.equal(m.comparison, 1);
    assert.equal(m.format(m.maxWork), '454,55');
    m.hot = 1000;
    m.cold = 290;
    m.requested = 710;
    assert.equal(m.comparison, 0);
    m.requested = 1000;
    assert.equal(m.comparison, 1);
});
