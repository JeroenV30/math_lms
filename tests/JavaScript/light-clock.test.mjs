import test from 'node:test';
import assert from 'node:assert/strict';
import { lightClock } from '../../resources/js/visualisations/light-clock.js';

test('De lichtklok telt bij 0,6 c per volledige tik 2 ns tegenover 2,5 ns in het lab', () => {
    const clock = lightClock();
    assert.deepEqual([clock.height, clock.labX, clock.elapsed, clock.labElapsed], [48, 76, 1, 1.25]);
    clock.phase = 1;
    assert.deepEqual([clock.height, clock.labX, clock.elapsed, clock.labElapsed], [0, 112, 2, 2.5]);
    clock.beta = 0;
    assert.equal(clock.gamma, 1);
    assert.equal(clock.labX, 40);
});

test('In het lab legt de puls bij elke instelling 48 tekeneenheden per nanoseconde af', () => {
    const clock = lightClock();
    for (let b = 0; b <= 19; b++) {
        clock.beta = b / 20;
        for (let j = 0; j <= 20; j++) {
            clock.phase = j / 20;
            const vertical = j <= 10 ? clock.height : 96 - clock.height;
            const length = Math.hypot(clock.labX - 40, vertical);
            assert.ok(Math.abs(length - clock.labElapsed * 48) < 1e-10);
            assert.ok(clock.labX + 20 < 374 && clock.height >= 0 && clock.height <= 48);
        }
    }
});
