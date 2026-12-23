import test from 'node:test';
import assert from 'node:assert/strict';
import { searchSteps, searchTrace } from '../../resources/js/visualisations/search-steps.js';

test('Beide zoekmethoden vinden alle waarden en sluiten ontbrekende getallen uit', () => {
    const { values } = searchSteps();
    for (let target = 1; target <= 50; target++) {
        for (const binary of [false, true]) {
            const trace = searchTrace(values, target, binary);
            assert.equal(trace.at(-1).found, values.includes(target));
            assert.ok(trace.length <= (binary ? 4 : 15));
            if (trace.at(-1).found) assert.equal(trace.at(-1).value, target);
            else assert.ok(trace.at(-1).left > trace.at(-1).right);
            if (!binary) assert.deepEqual(trace.map(p => p.index), trace.map((_, i) => i));
        }
    }
});

test('Een afgeronde zoekactie houdt haar eigen teller als de andere verder zoekt', () => {
    const m = searchSteps();
    m.previous();
    assert.equal(m.step, 0);
    for (let i = 0; i < 16; i++) m.next();
    assert.equal(m.step, 15);
    assert.deepEqual(m.searches.map(s => s.count), [15, 4]);
    assert.equal(m.searches[1].path, '23 → 39 → 46 → 49');
    m.previous();
    assert.equal(m.state(m.searches[0], 14), 'open');
    assert.equal(m.state(m.searches[1], 14), 'found');
    m.step = 0;
    m.target = 1;
    m.next();
    assert.equal(m.searches[0].status, 'Ontbreekt');
    assert.equal(m.state(m.searches[1], 14), 'out');
    assert.equal(m.state(m.searches[1], 7), 'checked');
});
