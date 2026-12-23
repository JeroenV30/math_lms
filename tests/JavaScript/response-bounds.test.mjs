import test from 'node:test';
import assert from 'node:assert/strict';
import { responseBounds } from '../../resources/js/visualisations/response-bounds.js';

test('Onder- en bovengrens variëren alleen de ontbrekende antwoorden', () => {
    const m = responseBounds({ total: '100', returned: '60', yes: '42' });
    assert.equal(m.lower, '42%');
    assert.equal(m.upper, '82%');
    for (m.extra = 0; m.extra <= m.missing; m.extra++) {
        assert.equal(m.respondents, '70%');
        assert.equal(m.estimate, (42 + m.extra) + '%');
        assert.deepEqual(m.segments.map(parseFloat), [42, m.extra, 40 - m.extra, 18]);
    }
});

test('Bij volledige respons vallen de grenzen samen en telt ook nul als antwoord', () => {
    for (const yes of [0, 1, 3]) {
        const m = responseBounds({ total: 3, returned: 3, yes });
        assert.equal(m.lower, m.upper);
        assert.equal(m.estimate, m.respondents);
        assert.equal(m.respondents, ['0%', '33,33%', null, '100%'][yes]);
    }
    for (const [total, returned, yes] of [[4, 0, 0], [1, 2, 1], [4, 2, 3], [4, 1.5, 1],
        [2, 1, -1], [1, 1, ''], [1, 1, undefined], [Infinity, 2, 1]]) {
        assert.equal(responseBounds({ total, returned, yes }).valid, false);
    }
});
