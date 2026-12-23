import test from 'node:test';
import assert from 'node:assert/strict';
import { inferenceTable } from '../../resources/js/visualisations/inference-table.js';

test('Implicatie onderscheidt modus ponens, modus tollens en de twee omkeringen', () => {
    const m = inferenceTable();
    assert.equal(m.rows.filter(r => r.counter).length, 0);
    for (const [second, conclusion, example] of [
        ['Q', 'P', [false, true]],
        ['¬Q', '¬P', undefined],
        ['¬P', '¬Q', [false, true]],
    ]) {
        m.settings[1].selected = second;
        m.settings[2].selected = conclusion;
        assert.deepEqual(m.rows.find(r => r.counter)?.values.slice(0, 2), example);
    }
});

test('Inclusieve disjunctie en onverenigbare premissen', () => {
    const m = inferenceTable();
    m.settings[0].selected = 'P ∨ Q';
    m.settings[2].selected = '¬Q';
    assert.deepEqual(m.rows.find(r => r.counter).values, [true, true, true, true, false]);
    m.settings[1].selected = '¬P';
    m.settings[2].selected = 'Q';
    assert.equal(m.rows.some(r => r.counter), false);
    m.settings[0].selected = 'P ∧ Q';
    assert.equal(m.rows.some(r => r.possible), false);
    assert.match(m.verdict, /geen enkele/);
});

test('Alle 48 combinaties hebben vier rijen met hoogstens twee tegenvoorbeelden', () => {
    const m = inferenceTable();
    for (const first of m.settings[0].options) {
        for (const second of m.settings[1].options) {
            for (const last of m.settings[2].options) {
                [first, second, last].forEach((value, i) => { m.settings[i].selected = value; });
                assert.equal(m.rows.length, 4);
                const counterexamples = m.rows.filter(r => r.counter).length;
                assert.ok(counterexamples <= 2);
                assert.equal(m.verdict.includes('Beide'), counterexamples === 2);
                assert.equal(m.verdict.startsWith('Ongeldig'), counterexamples > 0);
            }
        }
    }
});
