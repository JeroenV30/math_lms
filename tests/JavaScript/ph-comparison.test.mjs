import test from 'node:test';
import assert from 'node:assert/strict';
import { phComparison } from '../../resources/js/visualisations/ph-comparison.js';

test('Drie pH-stappen betekenen een factor duizend in tegengestelde richting', () => {
    const model = phComparison();
    assert.equal(model.larger, 'A');
    assert.equal(model.ratio, 1000);
    assert.deepEqual([model.width('a'), model.width('b')], ['100%', '0.1%']);
    model.b = 2.5;
    assert.equal(model.larger, 'B');
    assert.equal(model.factor, '3,162');
    assert.equal(model.fmt(model.b), '2,5');
});

test('De balklengtes volgen de verhouding tussen de twee activiteiten bij elke schuifstand', () => {
    const model = phComparison();
    for (let a = 0; a <= 140; a++) {
        for (let b = 0; b <= 140; b++) {
            model.a = a / 10;
            model.b = b / 10;
            const x = parseFloat(model.width('a'));
            const y = parseFloat(model.width('b'));
            const expected = 10 ** (-model.a) / 10 ** (-model.b);
            assert.equal(Math.max(x, y), 100);
            assert.ok(Math.abs((x / y) / expected - 1) < 1e-12);
            assert.equal(model.difference === 0, a === b);
        }
    }
});
