import test from 'node:test';
import assert from 'node:assert/strict';
import { stageView } from '../../resources/js/visualisations/stage-view.js';

test('Van alle stoelen klopt de zichtlijn, inclusief beide randen van het scherm', () => {
    const view = stageView();
    assert.equal(view.blocked, true);
    for (const [seat, crossing] of [[45, 105], [165, 165], [285, 225]]) {
        view.seat = seat;
        for (let x = 105; x <= 225; x += 10) {
            view.screen = x;
            assert.equal(view.intersection, crossing);
            assert.equal(view.blocked, x - 30 <= crossing && crossing <= x + 30);
            assert.equal(view.result.includes('rand'), [x - 30, x + 30].includes(crossing));
        }
    }
});
