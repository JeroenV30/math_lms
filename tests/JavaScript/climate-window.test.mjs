import test from 'node:test';
import assert from 'node:assert/strict';
import { climateWindow } from '../../resources/js/visualisations/climate-window.js';

const series = Array.from({ length: 60 }, (_, i) => i / 10 - 1).join(';');

test('Een periode bevat beide grensjaren en verschuift bij de laatste waarneming', () => {
    const w = climateWindow({ first: '1961', values: series });
    assert.equal(w.label, '1961–1990');
    assert.equal(w.temperature, '0,45 °C');
    w.setYears(1);
    w.start = w.last;
    assert.equal(w.label, '2020');
    assert.equal(w.temperature, '4,90 °C');
    assert.match(w.svg, /<circle/);
    w.setYears(10);
    assert.equal(w.label, '2011–2020');
    assert.equal(w.temperature, '4,45 °C');
    w.setYears(30);
    assert.equal(w.label, '1991–2020');
    assert.equal(w.temperature, '3,45 °C');
});

test('De verticale schaal blijft gelijk, ook bij een negatief of nulgemiddelde', () => {
    const values = ['-0,05', '0', ...Array(28).fill('0')].join(';');
    const w = climateWindow({ first: 2001, values });
    assert.equal(w.temperature, '0,00 °C');
    const plot = w.svg.match(/<polyline[^>]+>/)[0];
    w.setYears(1);
    assert.equal(w.temperature, '-0,05 °C');
    assert.ok(w.svg.includes(plot));
    w.setYears(10);
    assert.equal(w.temperature, '-0,01 °C');
});

test('Ontbrekende jaren of waarden worden niet voor nul aangezien', () => {
    for (const values of ['', '1;2', series.replace(';', ';;'), series + ';x']) {
        assert.equal(climateWindow({ first: 1961, values }).valid, false);
    }
    assert.equal(climateWindow({ values: series }).valid, false);
});
