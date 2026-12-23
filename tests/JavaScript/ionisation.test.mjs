import test from 'node:test';
import assert from 'node:assert/strict';
import { ionisation } from '../../resources/js/visualisations/ionisation.js';

const pairs = 'Li,5.39,Na,5.14;Be,9.32,Mg,7.65;B,8.30,Al,5.99;C,11.26,Si,8.15;N,14.53,P,10.49;O,13.62,S,10.36;F,17.42,Cl,12.97;Ne,21.56,Ar,15.76';

test('De kolommen koppelen de twee perioden aan de juiste groepen', () => {
    const model = ionisation({ pairs });
    assert.equal(model.valid, true);
    assert.deepEqual(model.columns.map(c => c.group), [1, 2, 13, 14, 15, 16, 17, 18]);
    assert.deepEqual(model.column.symbols, ['B', 'Al']);
    assert.equal(model.difference(0), '-1,02 eV t.o.v. Be');
    assert.equal(model.difference(1), '-1,66 eV t.o.v. Mg');
    model.selected = 0;
    assert.equal(model.difference(1), 'Begin van de periode');
    model.selected = 5;
    assert.equal(model.difference(1), '-0,13 eV t.o.v. P');
    model.selected = 7;
    assert.equal(model.difference(0), '+4,14 eV t.o.v. F');
    assert.equal(model.fmt(model.column.energies[1]), '15,76');
});

test('Ontbrekende gegevens, ongeldige symbolen en waarden buiten de grafiek worden afgewezen', () => {
    for (const data of ['', pairs.slice(0, -6), pairs.replace('Li', '<img>'),
        pairs.replace('5.39', '0'), pairs.replace('5.39', '26'), pairs.replace('5.39', 'NaN')]) {
        assert.equal(ionisation({ pairs: data }).valid, false);
    }
});
