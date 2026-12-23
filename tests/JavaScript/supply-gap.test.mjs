import test from 'node:test';
import assert from 'node:assert/strict';
import { supplyGap } from '../../resources/js/visualisations/supply-gap.js';

const data = { demand: '6', hours: '2', wind: '4', store: '0;2.5;0', limits: '0;2;3' };

test('De beschikbare batterij-energie is al gecorrigeerd voor het ontlaadrendement', () => {
    const m = supplyGap(data);
    assert.deepEqual(m.options.map(o => o.missing), [4, 0, 0]);
    m.wind = 2;
    assert.deepEqual(m.options.map(o => o.missing), [8, 1.5, 2]);
    assert.deepEqual(m.options.map(o => o.imported), [0, 2, 3]);
    m.wind = 2.75;
    assert.deepEqual(m.options.map(o => o.gap), [3.25, 0, 0.25]);
    for (m.wind = 0; m.wind <= 6; m.wind += 0.25) {
        for (const o of m.options) {
            assert.equal(m.wind + o.battery + o.imported + o.gap, 6);
            assert.equal(o.missing, o.gap * 2);
        }
    }
});

test('Geen negatieve of ontbrekende capaciteiten en geen ongeldige blokduur', () => {
    for (const invalid of [{ hours: 0 }, { wind: 7 }, { store: '0;;0' }, { limits: '1;2;-1' }, { limits: '1;2' }]) {
        assert.equal(supplyGap({ ...data, ...invalid }).valid, false);
    }
});
