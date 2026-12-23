import test from 'node:test';
import assert from 'node:assert/strict';
import { ruleTest } from '../../resources/js/visualisations/rule-test.js';

test('Een proef legt de voorspelling vast voordat de regel wordt getoetst', () => {
    const m = ruleTest();
    m.numbers = ['2', '4', '6'];
    m.check();
    assert.equal(m.attempts.length, 0);
    for (const [numbers, fits] of [
        [[2, 4, 6], true], [[-3, 0, 7], true], [[3, 3, 4], false],
        [[1, 5, 5], false], [[9, 2, 1], false], [['2', '10', '100'], true],
    ]) {
        m.numbers = numbers;
        m.prediction = 'no';
        m.check();
        assert.equal(m.attempts[0].fits, fits);
        assert.equal(m.attempts[0].expected, false);
        assert.equal(m.prediction, '');
    }
    assert.equal(m.attempts.length, 6);
    assert.equal(m.attempts.at(-1).triple, '2 · 4 · 6');
    m.revealed = true;
    m.prediction = 'yes';
    m.check();
    assert.equal(m.attempts.length, 6);
    m.reset();
    assert.deepEqual(m.attempts, []);
    assert.equal(m.revealed, false);
    assert.equal(m.ready, false);
});

test('Ontbrekende, te grote en niet-gehele invoer levert geen proef op', () => {
    const m = ruleTest();
    m.prediction = 'yes';
    for (const n of ['', null, undefined, 'tekst', '1.5', -1000, 1000]) {
        m.numbers = [n, 2, 3];
        m.check();
        assert.equal(m.attempts.length, 0);
    }
});
