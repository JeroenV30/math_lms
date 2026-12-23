import test from 'node:test';
import assert from 'node:assert/strict';
import { positionControl } from '../../resources/js/visualisations/position-control.js';

test('De regelaar voert bij elke stap de gekozen fractie van de resterende fout uit', () => {
    const model = positionControl();
    assert.deepEqual(model.positions, [0, 5, 7.5, 8.75, 9.375, 9.6875, 9.84375]);
    model.gain = 1.5;
    model.step = 2;
    assert.deepEqual([model.before, model.error, model.change, model.after], [15, -5, -7.5, 7.5]);
    assert.equal(model.fmt(model.after), '7,5');
    model.gain = 0.9;
    model.step = 6;
    assert.equal(model.fmt(model.after), '9,99999');
});

test('Zonder versterking staat de aandrijving stil, met K = 1 bereikt ze het doel in één stap', () => {
    const model = positionControl();
    model.gain = 0;
    assert.ok(model.positions.every(value => value === 0));
    model.gain = 1;
    assert.deepEqual(model.positions, [0, 10, 10, 10, 10, 10, 10]);
    model.gain = 2;
    assert.deepEqual(model.positions, [0, 20, 0, 20, 0, 20, 0]);
});

test('De fout volgt de meetkundige rij en alle instelbare posities blijven zichtbaar', () => {
    const model = positionControl();
    for (let k = 0; k <= 22; k++) {
        model.gain = k / 10;
        for (let step = 1; step <= 6; step++) {
            model.step = step;
            const expected = 10 * (1 - model.gain) ** step;
            assert.ok(Math.abs(10 - model.after - expected) < 1e-10);
            const marker = model.svg.match(/cy="([^"]+)" r="9"/);
            assert.ok(Number(marker[1]) >= 20 && Number(marker[1]) <= 212);
        }
    }
});
