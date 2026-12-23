import test from 'node:test';
import assert from 'node:assert/strict';
import { orbitSectors } from '../../resources/js/visualisations/orbit-sectors.js';

test('Een cirkel geeft gelijke draaihoeken, een ellips een grotere hoek bij het perihelium', () => {
    const m = orbitSectors();
    m.e = 0;
    assert.equal(m.near.label, '36°');
    assert.equal(m.far.label, '36°');
    m.e = 0.6;
    assert.ok(m.near.angle > m.far.angle);
    assert.ok(m.near.dy > m.far.dy);
});

test('Elk perk beslaat het ingestelde deel van de ellips, ook bij grote excentriciteit', () => {
    const m = orbitSectors();
    for (let i = 0; i <= 15; i++) {
        m.e = i / 20;
        for (m.percent = 2; m.percent <= 20; m.percent++) {
            for (const near of [true, false]) {
                const { x, dy, path } = m.sector(near);
                // Maak van de ellips een eenheidscirkel. Het cirkelsegment
                // plus de driehoek tussen koorde en brandpunt is het perk.
                const cos = (x - 180) / 151;
                const sin = dy / m.b;
                assert.ok(Math.abs(cos ** 2 + sin ** 2 - 1) < 1e-10);
                const segment = Math.acos(near ? cos : -cos) - (near ? cos : -cos) * sin;
                const triangle = (near ? 1 : -1) * (x - m.sun) / 151 * sin;
                assert.ok(Math.abs((segment + triangle) / Math.PI - m.percent / 100) < 1e-10);
                assert.doesNotMatch(path, /NaN|Infinity/);
            }
        }
    }
});
