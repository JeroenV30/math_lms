import test from 'node:test';
import assert from 'node:assert/strict';
import { cityBlock } from '../../resources/js/visualisations/city-block.js';

test('Drie stedenbouwkundige varianten met een gelijk terrein en gelijke totale vloeroppervlakte', () => {
    const site = cityBlock();
    for (const [plan, floors, footprint] of [['court', 2, 2000], ['rows', 4, 1000], ['tower', 10, 400]]) {
        site.plan = plan;
        assert.equal(site.floors, floors);
        assert.equal(site.footprint, footprint);
        assert.equal(site.cells.length, 36);
        assert.equal(site.openArea + site.footprint, 3600);
        assert.equal(site.total, 4000);
    }
});
