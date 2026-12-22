import test from 'node:test';
import assert from 'node:assert/strict';
import { rateComparison } from '../../resources/js/visualisations/rate-comparison.js';

const data = { times: '0;1;2;4;8', a: '10;14;18;24;28', b: '0;6;12;20;25' };

test('de tijdstippen bepalen de afstand op de as en de noemer van de snelheid', () => {
    const plot = rateComparison(data);
    assert.deepEqual([plot.duration, plot.rate(0), plot.rate(1)], [2, 4, 6]);
    plot.end = 4;
    plot.start = 3;
    assert.deepEqual([plot.duration, plot.rate(0), plot.rate(1)], [4, 1, 1.25]);
    assert.match(plot.svg, /rect x="240" width="195"/);
});

test('een ander nulpunt verplaatst de lijnen en behoudt de snelheden', () => {
    const plot = rateComparison(data);
    const original = plot.svg;
    plot.subtract = true;
    assert.notEqual(plot.svg, original);
    assert.deepEqual([plot.rate(0), plot.rate(1)], [4, 6]);
    assert.doesNotMatch(plot.svg, /NaN|Infinity/);
});

test('een daling over drie dagen geeft een negatieve snelheid met decimale komma', () => {
    const graph = rateComparison({ times: '4;7', a: '3;1,8', b: '2;1,3' });
    assert.equal(graph.fmt(graph.rate(0)), '-0,4');
    assert.equal(graph.fmt(graph.rate(1)), '-0,23');
});

test('constante of afnemende reeksen zijn geldig, ontbrekende waarden en dubbele tijden niet', () => {
    const plot = rateComparison({ times: '0;2', a: '1,5;0,5', b: '0;0' });
    assert.equal(plot.rate(0), -0.5);
    assert.equal(plot.rate(1), 0);
    for (const bad of [{a: '1;2'}, {b: '0;1;;3;4'}, {times: '0;1;1;2;3'}, {times: '0;2;1;3;4'}]) {
        assert.equal(rateComparison({...data, ...bad}).valid, false);
    }
});
