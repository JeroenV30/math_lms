import test from 'node:test';
import assert from 'node:assert/strict';
import { readingOrder } from '../../resources/js/visualisations/reading-order.js';

test('Wisselen van volgorde toont evenveel fragmenten zonder de afloop weg te geven', () => {
    const story = readingOrder({ events: 'A| B |C|D', order: '3;1;4;2' });
    assert.deepEqual(story.visible, ['C']);
    story.advance(1);
    assert.deepEqual(story.visible, ['C', 'A']);
    story.narrative = false;
    assert.deepEqual(story.visible, ['A', 'B']);
    story.advance(8);
    assert.deepEqual(story.visible, ['A', 'B', 'C', 'D']);
    story.narrative = true;
    assert.deepEqual(story.visible, ['C', 'A', 'D', 'B']);
    story.advance(-9);
    assert.equal(story.count, 1);
});

test('Elk fragment is gevuld en komt precies eenmaal voor', () => {
    for (const order of ['2;1', '1;2;3;4', '0;1;2', '1;1;2', '1;2;3.5', '2;3;x']) {
        assert.equal(readingOrder({ events: 'A|B|C', order }).valid, false);
    }
    assert.equal(readingOrder({ events: 'A| |C', order: '1;2;3' }).valid, false);
});
