import test from 'node:test';
import assert from 'node:assert/strict';
import { fullAdder } from '../../resources/js/visualisations/full-adder.js';

test('Sombit en overdracht vormen samen de som voor alle acht invoerpatronen', () => {
    const m = fullAdder();
    assert.equal(m.equation, '1 + 1 + 0 = 2');
    for (let pattern = 0; pattern < 8; pattern++) {
        const bits = pattern.toString(2).padStart(3, '0').split('').map(Number);
        bits.forEach((value, i) => { if (m.inputs[i] !== value) m.toggle(i); });
        const total = bits.reduce((a, b) => a + b, 0);
        assert.equal(m.sum, total % 2);
        assert.equal(m.carryOut, Math.floor(total / 2));
        assert.equal(m.equation, bits.join(' + ') + ' = ' + total);
    }
});
