import test from 'node:test';
import assert from 'node:assert/strict';
import { cartCollision } from '../../resources/js/visualisations/cart-collision.js';

test('Even zware karren wisselen bij een elastische botsing van snelheid', () => {
    const model = cartCollision();
    model.time = -0.5;
    assert.deepEqual(model.speeds, [2, 0]);
    assert.deepEqual(model.positions, [16, 172]);
    model.time = 0;
    assert.deepEqual(model.positions, [128, 172]);
    assert.deepEqual(model.speeds, [0, 2]);
    model.elastic = false;
    assert.deepEqual(model.speeds, [1, 1]);
    assert.equal(model.kinetic, 0.5);
});

test('Impuls blijft behouden en het energieverlies volgt uit de botsingssoort', () => {
    const model = cartCollision();
    for (const elastic of [true, false]) {
        model.elastic = elastic;
        for (let m = 0.25; m <= 1.5; m += 0.25) {
            model.massB = m;
            for (let i = -10; i <= 10; i++) {
                model.time = i / 20;
                const [a, b] = model.positions;
                assert.ok(a >= 0 && b + 44 <= 392 && b - a >= 44 - 1e-10);
                assert.ok(Math.abs(model.momentum - 1) < 1e-10);
                const loss = i >= 0 && !elastic ? m / (0.5 + m) : 0;
                assert.ok(Math.abs(1 - model.kinetic - loss) < 1e-10);
                if (i >= 0 && elastic) {
                    assert.equal(Math.sign(model.speeds[0]), Math.sign(0.5 - m));
                    assert.ok(Math.abs(model.speeds[1] - model.speeds[0] - 2) < 1e-10);
                }
            }
        }
    }
});
