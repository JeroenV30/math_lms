import test from 'node:test';
import assert from 'node:assert/strict';
import { byteView } from '../../resources/js/visualisations/byte-view.js';

test('Elk bitpatroon geeft dezelfde waarde in drie talstelsels', () => {
    const m = byteView();
    for (let value = 0; value < 256; value++) {
        m.value = value;
        assert.equal(m.binary.length, 8);
        assert.equal(m.hex.length, 2);
        assert.equal(parseInt(m.hex, 16), value);
        assert.equal(m.binary, m.groups.flat().map(weight => m.bit(weight)).join(''));
        assert.equal(m.terms.split(' + ').reduce((sum, term) => sum + Number(term), 0), value);
    }
});

test('ASCII maakt onderscheid tussen een letter, een spatie, een stuurteken en een waarde buiten het bereik', () => {
    const m = byteView();
    assert.equal(m.ascii, 'A');
    m.toggle(32);
    assert.deepEqual([m.hex, m.ascii], ['61', 'a']);
    m.toggle(128);
    assert.equal(m.ascii, 'Buiten ASCII');
    m.value = 32;
    assert.equal(m.ascii, 'Spatie');
    for (const n of [0, 31, 127]) {
        m.value = n;
        assert.equal(m.ascii, 'Stuurteken');
    }
});
