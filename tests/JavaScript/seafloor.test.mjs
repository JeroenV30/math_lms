import test from 'node:test';
import assert from 'node:assert/strict';
import { seafloor } from '../../resources/js/visualisations/seafloor.js';

test('Symmetrie geeft twee keer de afstand van één boorkern tot de rugas', () => {
    const m = seafloor();
    assert.deepEqual([m.westKm, m.eastKm, m.span, m.speed], [120, 120, 240, 4]);
    m.west = 1.5;
    assert.deepEqual([m.westKm, m.eastKm, m.span, m.speed], [90, 120, 210, 3.5]);
});

test('Jaargroepen sluiten op beide flanken aan en passen op de vaste schaal', () => {
    const m = seafloor();
    for (m.age = 1; m.age <= 10; m.age++) {
        for (m.west = 0.5; m.west <= 4; m.west += 0.5) {
            m.east = 4.5 - m.west;
            const bands = [...m.bands.matchAll(/<rect x="(\d+)" y="42" width="(\d+)"/g)]
                .map(([, x, w]) => [+x, +x + +w]).sort(([a], [b]) => a - b);
            assert.equal(bands.length, 2 * m.age);
            assert.equal(bands[0][0], 186 - m.westKm * 0.4);
            assert.equal(bands.at(-1)[1], 186 + m.eastKm * 0.4);
            assert.ok(bands.every(([a, b], i) => a >= 26 && b <= 346 && (!i || a === bands[i - 1][1])));
        }
    }
});
