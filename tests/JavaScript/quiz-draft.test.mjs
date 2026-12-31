import test from 'node:test';
import assert from 'node:assert/strict';
import { saveDraft, loadDraft, clearDraft, draftKey } from '../../resources/js/quiz.js';

test('Concepten zijn gescheiden per cursus, module en poging', () => {
    const data = new Map();
    const store = { getItem: k => data.get(k), setItem: (k,v) => data.set(k,v), removeItem: k => data.delete(k) };
    const key = draftKey('a', 1, 'versie');
    const answers = { test: ['b','a'], radio: ['3'] };
    saveDraft(store, key, answers);
    assert.deepEqual(loadDraft(store, key), answers);
    for (const other of [draftKey('a', 2, 'versie'), draftKey('b', 1, 'versie'), draftKey('a', 1, 'nieuw')]) {
        assert.equal(loadDraft(store, other), null);
        clearDraft(store, other);
    }
    assert.deepEqual(loadDraft(store, key), answers);
    clearDraft(store, key);
    assert.equal(loadDraft(store, key), null);
});

test('Defecte en geblokkeerde opslag verhinderen het toetsen niet', () => {
    for (const raw of ['{', 'null', '[]', '{"x": [42]}']) {
        assert.equal(loadDraft({getItem: () => raw}, 'k'), null);
    }
    assert.equal(loadDraft(null, 'k'), null);
    assert.equal(saveDraft(null, 'k', {}), false);
    clearDraft(null, 'k');
});
