import test from 'node:test';
import assert from 'node:assert/strict';
import { stellarRadius } from '../../resources/js/visualisations/stellar-radius.js';

test('Een modelster met halve temperatuur en dezelfde lichtkracht heeft vier keer de straal', () => {
    const m = stellarRadius();
    assert.deepEqual([m.x, m.y, m.radius], [308, 126, 1]);
    m.temperature = 0.5;
    assert.deepEqual([m.x, m.y, m.radius], [348, 126, 4]);
    m.temperature = 4;
    m.exponent = -4;
    assert.deepEqual([m.x, m.y, m.radius], [68, 230, 0.000625]);
    assert.equal(m.fmt(m.radius), '0,000625');
    m.exponent = 4;
    m.temperature = 0.5;
    assert.deepEqual([m.x, m.y, m.radius], [348, 22, 400]);
});

test('De referentielijn volgt overal L = T tot de vierde macht in zonne-eenheden', () => {
    const m = stellarRadius();
    for (const point of m.solarRadiusCurve.split(' ')) {
        const [x, y] = point.split(',').map(Number);
        m.temperature = 4 - (x - 68) / 80;
        m.exponent = (126 - y) / 26;
        assert.ok(Math.abs(m.radius - 1) < 1e-10);
        assert.ok(y >= 22 && y <= 230);
    }
});
