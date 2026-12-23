import test from 'node:test';
import assert from 'node:assert/strict';
import { marketShift } from '../../resources/js/visualisations/market-shift.js';

test('Verschuivingen leiden bij alle combinaties tot een zichtbaar snijpunt', () => {
    const m = marketShift({ intercept: '140', slope: '10' });
    assert.equal(m.quantity, 70);
    assert.equal(m.price, 7);
    for (m.demand = 0; m.demand <= m.limit; m.demand += m.step) {
        for (m.supply = 0; m.supply <= m.limit; m.supply += m.step) {
            assert.equal(m.requested(m.price), m.offered(m.price));
            assert.ok(m.y(m.price) > 29 && m.y(m.price) < 221);
            assert.ok(m.x(m.quantity) > 45 && m.x(m.quantity) < 315);
            assert.equal(m.price === m.initial, m.demand === m.supply);
        }
    }
});

test('Bij gelijke verschuivingen stijgt de hoeveelheid en blijft de prijs gelijk', () => {
    const m = marketShift({ intercept: 140, slope: 10 });
    m.demand = 30;
    assert.equal(m.price, 8.5);
    assert.equal(m.quantity, 85);
    m.supply = 30;
    assert.equal(m.price, 7);
    assert.equal(m.quantity, 100);
    assert.equal(m.line(m.offered), '279,29 171,221');
    assert.equal(marketShift({ intercept: 140, slope: 0 }).valid, false);
});
