import test from 'node:test';
import assert from 'node:assert/strict';
import { resistorNetwork } from '../../resources/js/visualisations/resistor-network.js';

test('Omschakelen tussen serie en parallel behoudt de bronspanning en de weerstanden', () => {
    const m = resistorNetwork();
    assert.deepEqual(m.rows, [
        { voltage: 2, current: 10, power: 20 },
        { voltage: 4, current: 10, power: 40 },
        { voltage: 6, current: 10, power: 60 },
    ]);
    m.parallel = true;
    assert.equal(m.fmt(m.resistance), '133,33');
    assert.deepEqual(m.rows.map(r => r.current), [30, 15, 45]);
});

test('Bij alle instellingen gelden de stroom-, spanning- en vermogensbalans', () => {
    const m = resistorNetwork();
    function near(a, b) { assert.ok(Math.abs(a - b) < 1e-9); }
    for (const parallel of [true, false]) {
        m.parallel = parallel;
        for (m.r1 = 100; m.r1 <= 1000; m.r1 += 100) {
            for (m.r2 = 100; m.r2 <= 1000; m.r2 += 100) {
                for (m.voltage = 1; m.voltage <= 12; m.voltage++) {
                    const [a, b, source] = m.rows;
                    near(a.power + b.power, source.power);
                    near(1000 * a.voltage, a.current * m.r1);
                    near(1000 * b.voltage, b.current * m.r2);
                    if (parallel) {
                        near(a.current + b.current, source.current);
                        near(a.voltage, b.voltage);
                        assert.ok(m.resistance < Math.min(m.r1, m.r2));
                    } else {
                        near(a.voltage + b.voltage, source.voltage);
                        near(a.current, b.current);
                        assert.ok(m.resistance > Math.max(m.r1, m.r2));
                    }
                }
            }
        }
    }
});
