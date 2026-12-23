import test from 'node:test';
import assert from 'node:assert/strict';
import { seismicMap } from '../../resources/js/visualisations/seismic-map.js';

const network = { a: '0;0;10', b: '80;0;10', c: '40;70;8', factor: 5 };

test('De derde cirkel kiest de noordelijke van twee mogelijke bronnen', () => {
    const m = seismicMap(network);
    const first = m.map;
    assert.equal(m.distance(0), '50 km');
    assert.equal(first.match(/<circle/g).length, 4);
    m.third = true;
    assert.equal(m.map.match(/<circle/g).length, 6);
    assert.equal(m.distance(2), '40 km');
    assert.equal(first.slice(first.lastIndexOf('<path')), m.map.slice(m.map.lastIndexOf('<path')));
    const [[ax, ay, ar], [bx, by], [cx, cy, cr]] =
        [...m.map.matchAll(/<circle cx="([^"]+)" cy="([^"]+)" r="([^"]+)" fill="none"/g)]
            .map(match => match.slice(1).map(Number));
    assert.equal(ay, by);
    assert.equal((ax + bx) / 2, cx);
    const dy = Math.sqrt(ar ** 2 - (cx - ax) ** 2);
    assert.ok(Math.abs(ay - dy - cy - cr) < 1e-8);
    assert.ok(ay + dy - cy > cr);
});

test('Een foutband heeft nooit een negatieve binnenstraal', () => {
    const m = seismicMap(network);
    m.bands = m.third = true;
    assert.deepEqual(m.range(0), [45, 55]);
    assert.deepEqual(m.range(2), [35, 45]);
    m.errorC = 12;
    assert.deepEqual(m.range(2), [0, 100]);
    assert.equal(m.distance(1), '45–55 km');
    assert.equal(seismicMap({ ...network, c: '0;0;' }).valid, false);
});
