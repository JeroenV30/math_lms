import test from 'node:test';
import assert from 'node:assert/strict';
import { binaryEntropy, entropy } from '../../resources/js/visualisations/binary-entropy.js';

test('Een zekere uitkomst heeft entropie nul en twee even waarschijnlijke uitkomsten geven één bit', () => {
    const m = binaryEntropy();
    assert.equal(m.average, 1);
    assert.equal(m.curve.split(' ').length, 101);
    assert.equal(entropy(0), 0);
    assert.equal(entropy(1), 0);
    m.percent = 25;
    assert.equal(m.fmt(m.average), '0,811');
});

test('Verwisselen van de uitkomsten laat de entropie onveranderd', () => {
    const m = binaryEntropy();
    for (m.percent = 0; m.percent <= 100; m.percent++) {
        assert.ok(Math.abs(m.average - entropy((100 - m.percent) / 100)) < 1e-12);
        if (m.percent < 50) assert.ok(m.average < entropy((m.percent + 1) / 100));
    }
});
