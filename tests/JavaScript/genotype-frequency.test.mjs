import test from 'node:test';
import assert from 'node:assert/strict';
import { genotypeFrequency } from '../../resources/js/visualisations/genotype-frequency.js';

test('De drie aandelen tellen op tot één en geven dezelfde allelfrequentie terug', () => {
    const m = genotypeFrequency();
    assert.deepEqual(m.frequencies, [0.25, 0.5, 0.25]);
    for (m.percent = 0; m.percent <= 100; m.percent++) {
        const [aa, ab, bb] = m.frequencies;
        assert.ok(Math.abs(aa + ab + bb - 1) < 1e-12);
        assert.ok(Math.abs(aa + ab / 2 - m.p) < 1e-12);
        assert.equal(ab === 0.5, m.percent === 50);
        assert.ok(ab <= 0.5);
        assert.equal(m.indicators.match(/<circle/g).length, 3);
    }
});

test('De uitersten en een ongelijke verdeling blijven afleesbaar', () => {
    const m = genotypeFrequency();
    m.percent = 0;
    assert.equal(m.x, 56);
    assert.deepEqual(m.frequencies, [0, 0, 1]);
    m.percent = 100;
    assert.equal(m.x, 336);
    assert.deepEqual(m.frequencies, [1, 0, 0]);
    m.percent = 30;
    assert.deepEqual(m.frequencies.map(m.fmt), ['9%', '42%', '49%']);
});
