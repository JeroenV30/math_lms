import test from 'node:test';
import assert from 'node:assert/strict';
import { groupComposition } from '../../resources/js/visualisations/group-composition.js';

test('De samenstelling verandert het totaalcijfer bij gelijke uitkomsten per deelgroep', () => {
    const m = groupComposition({ low: '10', high: '30', reference: '25' });
    assert.deepEqual(m.groups.map(g => g.average), [20, 15]);
    assert.equal(m.difference, 5);
    for (m.share = 0; m.share <= 100; m.share += 5) {
        assert.equal(m.groups[0].average, 10 + m.share / 5);
        assert.equal(m.groups[1].average, 15);
        assert.equal(m.difference, m.share / 5 - 5);
    }
});

test('Als beide deelpercentages gelijk zijn, maakt de weging geen verschil', () => {
    const m = groupComposition({ low: 12.5, high: 12.5, reference: 0 });
    m.share = 100;
    assert.equal(m.difference, 0);
    for (const reference of [-10, 120, '', undefined, 'niet ingevuld']) {
        assert.equal(groupComposition({ low: 0, high: 100, reference }).valid, false);
    }
});
