import test from 'node:test';
import assert from 'node:assert/strict';
import { groupRates } from '../../resources/js/visualisations/group-rates.js';

test('Herleiden naar dezelfde noemer verandert de vergelijking van ongelijke groepen', () => {
    const m = groupRates({ a: '286', b: '14', na: '40046', nb: '26107' });
    assert.equal(m.fmt(m.ratio), '20,43');
    assert.deepEqual(m.groups.map(g => g.value), [286, 14]);
    m.base = 10000;
    assert.deepEqual(m.groups.map(g => m.fmt(g.value)), ['71,42', '5,36']);
    const ratio = m.ratio;
    assert.equal(m.fmt(ratio), '13,32');
    m.base = 1000;
    assert.ok(Math.abs(m.ratio - ratio) < 1e-10);
    assert.deepEqual(m.groups.map(g => m.fmt(g.value)), ['7,14', '0,54']);
});

test('De langste balk volgt de groep met de hoogste uitkomst en de invoer is begrensd', () => {
    const m = groupRates({ a: 10, b: 5, na: 100, nb: 25 });
    assert.equal(m.groups[0].width, '100%');
    m.base = 10000;
    assert.equal(m.groups[1].width, '100%');
    assert.equal(m.groups[0].width, '50%');
    for (const bad of [0, -4, 'x', 1.5, Infinity, undefined]) {
        assert.equal(groupRates({ a: 10, b: 20, na: bad, nb: 3 }).valid, false);
    }
});
