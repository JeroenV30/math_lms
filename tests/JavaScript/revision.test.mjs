import test from 'node:test';
import assert from 'node:assert/strict';
import { compareDrafts, revision } from '../../resources/js/visualisations/revision.js';

const changes = spans => spans.filter(s => s.changed).map(s => s.text);
const join = spans => spans.map(s => s.text).join('');

test('De oorspronkelijke versie blijft intact bij herformuleren en wissen', () => {
    const m = revision({ text: 'Zij zal het morgen doen.' });
    assert.deepEqual(changes(m.changes.after), []);
    m.draft = 'Zij doet het morgen!';
    assert.deepEqual(changes(m.changes.before), ['zal', 'doen.']);
    assert.deepEqual(changes(m.changes.after), ['doet', '!']);
    assert.equal(join(m.changes.after), m.draft);
    m.draft = '';
    assert.deepEqual(changes(m.changes.before), ['Zij zal het morgen doen.']);
    assert.deepEqual(m.changes.after, []);
});

test('Herhalingen, interpunctie, woorden met accenten en witruimte blijven leesbaar', () => {
    for (const [a, b] of [['een een twee', 'een twee'], ['a b c', 'c a b'],
        ['Zo’n reünie.', 'Zo’n\n reünie.'], ['<b>Hé</b>', '🧭 Hé!  '], ['   ', '\n']]) {
        const { before, after } = compareDrafts(a, b);
        assert.equal(join(before), a);
        assert.equal(join(after), b);
    }
    assert.deepEqual(changes(compareDrafts('een een twee', 'een twee').before), ['een']);
    assert.deepEqual(changes(compareDrafts('Zo’n reünie.', 'Zo’n\n reünie.').after), []);
    assert.deepEqual(changes(compareDrafts('a b c', 'c a b').after), ['c']);
    assert.equal(compareDrafts('a', 'b'.repeat(401)), null);
    for (const text of ['', undefined, ' ', 'a'.repeat(401)]) assert.equal(revision({ text }).valid, false);
});
