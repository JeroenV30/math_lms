import test from 'node:test';
import assert from 'node:assert/strict';
import { tapeSteps } from '../../resources/js/visualisations/tape-steps.js';

test('De eerste lege cel bereiken en een stip schrijven zijn afzonderlijke stappen', () => {
    for (let n = 0; n <= 6; n++) {
        const m = tapeSteps();
        m.initial = n;
        m.previous();
        for (let i = 0; i <= n; i++) {
            assert.deepEqual([m.position, m.count, m.marked, m.stopped], [i, n, i < n, false]);
            m.next();
        }
        m.next();
        assert.deepEqual([m.position, m.count, m.step, m.marked, m.stopped], [n, n + 1, n + 1, true, true]);
        m.previous();
        assert.deepEqual([m.position, m.count, m.marked, m.stopped], [n, n, false, false]);
    }
});
