import test from 'node:test';
import assert from 'node:assert/strict';
import { causalRoutes } from '../../resources/js/visualisations/causal-routes.js';

test('Een signaal maakt alleen verschil bij een werkend circuit zonder tweede route', () => {
    const model = causalRoutes();
    for (const [circuit, manual, lights] of [
        [true, false, [true, false]],
        [true, true, [true, true]],
        [false, true, [false, false]],
        [false, false, [false, false]],
    ]) {
        Object.assign(model, { circuit, manual });
        assert.deepEqual(model.cases.map(item => item.signal), [true, false]);
        assert.deepEqual(model.cases.map(item => item.light), lights);
        assert.equal(model.changes, lights[0] !== lights[1]);
    }
});
