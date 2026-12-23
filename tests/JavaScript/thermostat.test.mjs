import test from 'node:test';
import assert from 'node:assert/strict';
import { roomTemperatures, thermostat } from '../../resources/js/visualisations/thermostat.js';

test('De kamer koelt eerst af en de verwarming blijft tussen de schakelgrenzen in dezelfde stand', () => {
    const { regulated, unheated } = roomTemperatures(0);
    assert.deepEqual(regulated.slice(0, 3), [20, 19, 19.45]);
    assert.ok(regulated[3] > regulated[2]);
    assert.ok(unheated[2] < unheated[1]);
    const high = regulated.findIndex(t => t >= 21);
    assert.ok(high > 0);
    assert.ok(regulated[high + 1] < regulated[high]);
});

test('Bij alle buitenwaarden volgt de passieve kamer de afkoelformule en compenseert de regeling het verlies', () => {
    for (let outside = 0; outside <= 18; outside++) {
        const { regulated, unheated } = roomTemperatures(outside);
        assert.equal(regulated.length, 41);
        assert.equal(unheated.length, 41);
        for (const [i, t] of unheated.entries()) {
            assert.ok(Math.abs(t - (outside + (20 - outside) * 0.95 ** i)) < 1e-10);
            assert.ok(regulated[i] >= t && regulated[i] > 18 && regulated[i] < 22.4);
        }
    }
});

test('In een koudere omgeving zijn meer verwarmingsstappen nodig voor dezelfde regeling', () => {
    const m = thermostat();
    assert.equal(m.finalValue(m.series.unheated), '11,3 °C');
    assert.equal(m.series.activeSteps, 15);
    assert.equal(m.line(m.series.regulated).split(' ').length, 41);
    m.outside = 0;
    assert.equal(m.series.activeSteps, 29);
    m.outside = 18;
    assert.equal(m.series.activeSteps, 2);
});
