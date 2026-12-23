import test from 'node:test';
import assert from 'node:assert/strict';
import { thresholdTable } from '../../resources/js/visualisations/threshold-table.js';

test('Een score op de grens telt als positief en gelijke scores blijven samen', () => {
    const m = thresholdTable({ scores: '100;50;50;0', labels: '1;0;1;0' });
    assert.deepEqual(m.counts, { tp: 2, fp: 1, fn: 0, tn: 1 });
    assert.deepEqual(m.measures.map(x => [x.n, x.d]), [[3, 4], [2, 3], [2, 2]]);
    m.threshold = 51;
    assert.deepEqual(m.counts, { tp: 1, fp: 0, fn: 1, tn: 2 });
    m.threshold = 101;
    assert.deepEqual(m.counts, { tp: 0, fp: 0, fn: 2, tn: 2 });
    assert.equal(m.measures[1].d, 0);
    assert.equal(m.ratio(0, 0), 'Niet bepaald');
    m.threshold = 0;
    assert.deepEqual(m.counts, { tp: 2, fp: 2, fn: 0, tn: 0 });
});

test('Geen echte positieven geeft ongedefinieerde recall. Ongeldige paren worden geweigerd', () => {
    assert.equal(thresholdTable({ scores: '1;2', labels: '0;0' }).measures[2].d, 0);
    for (const scores of ['1', '1;101', '1;-2', '1;', '1;1.5', 'x;2']) {
        assert.equal(thresholdTable({ scores, labels: '1;0' }).valid, false);
    }
    assert.equal(thresholdTable({ scores: '45', labels: '2' }).valid, false);
});
