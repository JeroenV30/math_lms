import test from 'node:test';
import assert from 'node:assert/strict';
import { hasBrokenCommand, withoutCodeBlocks } from '../../scripts/formula-check.mjs';

test('Dollartekens in codeblokken zijn geen formules', () => {
    for (const nl of ['\n', '\r\n']) {
        const source = ['$x$', '```python', 'print("$a$")', '```', '$y$'].join(nl);
        assert.deepEqual(withoutCodeBlocks(source).trim().split(/\s+/), ['$x$', '$y$']);
    }
});

test('Ontbrekende backslashes in rekenstappen vallen op, ook bij geldig KaTeX', () => {
    for (const formula of ['6\times4', '10 \text{m}', '\bar a', '\frac{1}{2}', '2{,}23pm0{,}05',
        'Delta x', '3cdot5', '20^circ', 'sqrt{x}', 'vec{a}', 'frac{3}{2}']) {
        assert.ok(hasBrokenCommand(formula), JSON.stringify(formula));
    }
});

test('Correcte commando’s, eenheden en gewone woorden blijven geldig', () => {
    for (const formula of ['6\\times4', '10\\ \\text{m}', '\\bar a', '\\Delta x', '20^\\circ',
        '2\\pm 0{,}1', '3\\cdot5', '\\frac{3}{2}', '100\\ \\mathrm{pm}', '\\text{Delta}', 'tempo']) {
        assert.equal(hasBrokenCommand(formula), false, formula);
    }
});
