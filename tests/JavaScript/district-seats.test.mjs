import test from 'node:test';
import assert from 'node:assert/strict';
import { districtSeats } from '../../resources/js/visualisations/district-seats.js';

test('Elke verdeling houdt alle 500 stemmen en dezelfde landelijke uitslag', () => {
    const m = districtSeats();
    for (m.shift = 0; m.shift <= 10; m.shift++) {
        assert.ok(m.districts.every(d => d.a + d.b === 100 && d.a >= 0 && d.b >= 0));
        assert.equal(m.districts.reduce((sum, d) => sum + d.a, 0), 200);
        assert.deepEqual(m.proportional, { a: 2, b: 3 });
        assert.equal(m.seats.a + m.seats.b + m.seats.tied, 5);
    }
});

test('De uitslag per district slaat om en gelijke standen blijven onbeslist', () => {
    const m = districtSeats();
    assert.deepEqual(m.seats, { a: 0, b: 5, tied: 0 });
    m.shift = 5;
    assert.deepEqual(m.seats, { a: 0, b: 2, tied: 3 });
    m.shift = 10;
    assert.deepEqual(m.seats, { a: 3, b: 2, tied: 0 });
    assert.deepEqual(m.districts.map(d => d.a), [60, 60, 60, 10, 10]);
});
