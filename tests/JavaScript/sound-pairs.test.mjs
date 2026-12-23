import test from 'node:test';
import assert from 'node:assert/strict';
import { soundPairs } from '../../resources/js/visualisations/sound-pairs.js';

test('Elke kandidaat wordt vergeleken met het gekozen woord, ook bij een andere beginpositie', () => {
    const m = soundPairs({ words: 'kat k ɑ t|lat l ɑ t|los l ɔ s|lot l ɔ t' });
    assert.deepEqual(m.candidates.map(c => c.changes), [[0], [0, 1, 2], [0, 1]]);
    m.picks = ['lat'];
    assert.equal(m.score, 3);
    m.focus = 3;
    m.revealed = true;
    m.restart();
    assert.deepEqual(m.picks, []);
    assert.equal(m.revealed, false);
    assert.deepEqual(m.candidates.map(c => c.pair), [false, true, true]);
    assert.equal(m.score, 1);
});

test('Segmentgrenzen komen uit de transcriptie, ook bij homofonen en tweeklanken', () => {
    const m = soundPairs({ words: 'wei ʋ ɛi|wij ʋ ɛi|wie ʋ i' });
    assert.deepEqual(m.candidates.map(c => c.changes), [[], [1]]);
    assert.equal(m.candidates[0].pair, false);
    for (const words of [undefined, 'kat', 'kat k ɑ t|kat k ɑ t', 'kat k ɑ t|at ɑ t', '|']) {
        assert.equal(soundPairs({ words }).valid, false);
    }
});
