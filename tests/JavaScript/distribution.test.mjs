import test from 'node:test';
import assert from 'node:assert/strict';
import { distribution } from '../../resources/js/visualisations/distribution.js';

test('Verdelingen met hetzelfde totaal kunnen verschillende laagste scores hebben', () => {
    const m = distribution({ equal: '6', first: '2', second: '10' });
    const data = () => m.options.map(o => [o.total, o.lowest]);
    assert.deepEqual(data(), [[12, 6], [12, 2]]);
    m.scores[1] = 12;
    assert.deepEqual(data(), [[12, 6], [14, 2]]);
    m.scores = [12, 2];
    assert.deepEqual(data(), [[12, 6], [14, 2]]);
    m.scores = [0, 0];
    assert.deepEqual(data(), [[12, 6], [0, 0]]);
});

test('Ontbrekende, gebroken en onmogelijke scores geven geen verdeling', () => {
    for (const first of [undefined, '', -1, 13, 'x', 1.5]) {
        assert.equal(distribution({ equal: 6, first, second: 10 }).valid, false);
    }
});
