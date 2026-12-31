import test from 'node:test';
import assert from 'node:assert/strict';
import { nearest, visibleRange } from '../../resources/js/knowledge-map.js';

test('De dichtstbijzijnde kerf ligt binnen het zichtbare deel van de kaart', () => {
    assert.equal(nearest([1, 5, 9], 6), 1);
    assert.equal(nearest([1, 5, 9], 6, 7, 12), 2);
    // Het einde van een periode hoort bij de volgende.
    assert.equal(nearest([1, 5, 9], 6, 0, 5), 0);
    assert.equal(nearest([1, 5, 9], 6, 10, 20), -1);
    assert.equal(nearest([], 6), -1);
    // Bij gelijke plaats wint de eerste; "Volgende" loopt langs de rest.
    assert.equal(nearest([4, 4, 4], 4), 0);
});

test('De periode bevat alle kerven op de begingrens en geen op de eindgrens', () => {
    const positions = [0, 7, 7, 26, 30];
    assert.deepEqual(visibleRange(positions, 7, 30), { first: 1, last: 3 });
    assert.deepEqual(visibleRange(positions, 30, Infinity), { first: 4, last: 4 });
    assert.equal(visibleRange(positions, 8, 26), null);
    assert.equal(visibleRange([], 0, Infinity), null);
});
