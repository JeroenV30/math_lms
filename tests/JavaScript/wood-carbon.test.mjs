import test from 'node:test';
import assert from 'node:assert/strict';
import { woodCarbon } from '../../resources/js/visualisations/wood-carbon.js';

test('De twee balken bevatten dezelfde koolstofmassa bij alle standen', () => {
    const m = woodCarbon();
    for (m.dryMass = 6; m.dryMass <= 60; m.dryMass += 6) {
        for (m.share = 40; m.share <= 55; m.share += 5) {
            assert.ok(Math.abs(m.carbonDioxide * 12 / 44 - m.carbon) < 1e-10);
            assert.ok(Math.abs(m.carbon / m.dryMass * 100 - m.share) < 1e-10);
            assert.ok(m.width(m.carbon) < m.width(m.dryMass));
            assert.ok(m.width(m.carbonDioxide) <= 300);
        }
    }
});

test('De koolstofmassa schaalt met de houtmassa en de gekozen fractie', () => {
    const m = woodCarbon();
    assert.equal(m.carbon, 15);
    assert.equal(m.carbonDioxide, 55);
    m.dryMass = 6;
    m.share = 40;
    assert.equal(m.format(m.carbon), '2,4 kg');
    assert.equal(m.format(m.carbonDioxide), '8,8 kg');
});
