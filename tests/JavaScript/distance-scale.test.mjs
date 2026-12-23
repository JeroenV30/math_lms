import test from 'node:test';
import assert from 'node:assert/strict';
import { distanceScale } from '../../resources/js/visualisations/distance-scale.js';

test('Verdubbeling van alle afstanden halveert de helling en behoudt de gemeten snelheden', () => {
    const graph = distanceScale({ d: '0,5;1;2', v: '-100;200;450' });
    assert.equal(graph.slope, 200);
    assert.equal(graph.speed, -100);
    assert.equal(graph.selectedY, 217);
    graph.factor = 2;
    assert.equal(graph.slope, 100);
    assert.equal(graph.distance, 1);
    assert.equal(graph.selectedY, 217);
    graph.index = 3;
    assert.deepEqual([graph.selectedX, graph.speed, graph.distance], [328, 450, 4]);
    assert.equal(graph.line, 'M56 202L328 142');
});

test('Iedere lijn eindigt op de rand van het diagram en ontbrekende metingen zijn ongeldig', () => {
    assert.equal(distanceScale({ d: '1;2', v: '0;0' }).line, 'M56 202L328 202');
    assert.equal(distanceScale({ d: '0.5;1', v: '600;1200' }).line, 'M56 202L124 22');
    assert.equal(distanceScale({ d: '0.5;1', v: '-150;-300' }).line, 'M56 202L124 247');
    for (const v of ['100', ';200', '30;-450', '100;x']) {
        assert.equal(distanceScale({ d: '1;2', v }).valid, false);
    }
});
