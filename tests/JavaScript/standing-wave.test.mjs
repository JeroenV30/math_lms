import test from 'node:test';
import assert from 'node:assert/strict';
import { standingWave } from '../../resources/js/visualisations/standing-wave.js';

test('Een buik bereikt twee uitersten per periode en de knopen blijven op nul', () => {
    const m = standingWave();
    assert.deepEqual(m.reading, [1, 1, 2]);
    m.time = 0.5;
    assert.equal(m.reading[2], -2);
    m.time = 0.25;
    assert.equal(m.fmt(m.reading[2]), '0');
    m.distance = 1;
    assert.equal(m.fmt(m.reading[0]), '-1');
    assert.equal(m.fmt(m.reading[1]), '1');
    assert.equal(m.fmt(m.reading[2]), '0');
});

test('De som voldoet op elk meetpunt en tijdstip aan de formule voor een staande golf', () => {
    const m = standingWave();
    for (let t = 0; t <= 40; t++) {
        m.time = t / 40;
        for (let d = 0; d <= 80; d++) {
            m.distance = d / 40;
            const expected = 2 * Math.sin(2 * Math.PI * m.distance) * Math.cos(2 * Math.PI * m.time);
            assert.ok(Math.abs(m.reading[2] - expected) < 1e-12);
            if (d % 20 === 0) assert.equal(m.fmt(m.reading[2]), '0');
        }
    }
    assert.equal(m.svg.match(/polyline/g).length, 3);
    m.showParts = false;
    assert.equal(m.svg.match(/polyline/g).length, 1);
});
