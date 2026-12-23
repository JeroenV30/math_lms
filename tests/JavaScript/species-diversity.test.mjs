import test from 'node:test';
import assert from 'node:assert/strict';
import { speciesDiversity } from '../../resources/js/visualisations/species-diversity.js';

test('Vier even talrijke soorten geven bij teruglegging 75% kans op twee verschillende soorten', () => {
    const m = speciesDiversity();
    assert.equal(m.percent, '75%');
    m.shift = 15;
    assert.deepEqual(m.counts, [70, 10, 10, 10]);
    assert.equal(m.percent, '48%');
    m.shift = 25;
    assert.equal(m.richness, 1);
    assert.equal(m.percent, '0%');
});

test('Bij een schevere verdeling daalt de diversiteit al voordat er soorten verdwijnen', () => {
    const m = speciesDiversity();
    let previous = 1;
    for (m.shift = 0; m.shift <= 25; m.shift++) {
        assert.equal(m.counts.reduce((sum, n) => sum + n), 100);
        assert.equal(m.marks.match(/translate/g).length, 100);
        assert.equal(m.richness, m.shift === 25 ? 1 : 4);
        assert.ok(m.different < previous);
        previous = m.different;
    }
});
