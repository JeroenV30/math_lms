import test from 'node:test';
import assert from 'node:assert/strict';
import { moonPhases } from '../../resources/js/visualisations/moon-phases.js';

test('standen gezien vanaf de noordkant en zichtbare verlichting vanaf de aarde', () => {
    const moon = moonPhases();
    for (const [angle, x, y, phase, lit] of [
        [0, 76, 0, 'Nieuwe maan', 0],
        [90, 0, -76, 'Eerste kwartier', 0.5],
        [180, -76, 0, 'Volle maan', 1],
        [270, 0, 76, 'Laatste kwartier', 0.5],
        [360, 76, 0, 'Nieuwe maan', 0],
    ]) {
        moon.angle = angle;
        assert.equal(moon.phase, phase);
        assert.ok(Math.abs(moon.x - x) < 1e-8 && Math.abs(moon.y - y) < 1e-8);
        assert.ok(Math.abs(moon.illuminated - lit) < 1e-8);
        assert.equal(moon.lightPath === '', lit === 0);
        assert.equal(moon.lightPath.includes('L0 -72'), lit === 0.5);
    }
    assert.equal(moon.days, '29,5');
});

test('de verlichte fractie groeit tot volle maan en neemt daarna symmetrisch af', () => {
    let previous = 0;
    for (let angle = 5; angle <= 180; angle += 5) {
        const moon = moonPhases({ angle });
        const other = moonPhases({ angle: 360 - angle });
        assert.ok(moon.illuminated > previous && moon.illuminated <= 1);
        assert.equal(moon.percentage, other.percentage);
        assert.doesNotMatch(moon.lightPath, /NaN|Infinity/);
        previous = moon.illuminated;
    }
    assert.equal(moonPhases({ angle: '60' }).percentage, '25%');
    assert.equal(moonPhases({ angle: 120 }).percentage, '75%');
});

test('de beginhoek blijft op een geldige stap van de schuifregelaar', () => {
    for (const [value, expected] of [['onbekend', 60], [-20, 0], [999, 360], ['89', 90]]) {
        assert.equal(moonPhases({ angle: value }).angle, expected);
    }
});
