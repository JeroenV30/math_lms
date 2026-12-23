const formulas = [
    { label: 'P → Q', test: (p, q) => !p || q },
    { label: 'P ∧ Q', test: (p, q) => p && q },
    { label: 'P ∨ Q', test: (p, q) => p || q },
    { label: 'P', test: p => p },
    { label: 'Q', test: (p, q) => q },
    { label: '¬P', test: p => !p },
    { label: '¬Q', test: (p, q) => !q },
];

export function inferenceTable() {
    return {
        settings: [
            { name: 'Premisse 1', selected: 'P → Q', options: formulas.slice(0, 3).map(f => f.label) },
            { name: 'Premisse 2', selected: 'P', options: formulas.slice(3).map(f => f.label) },
            { name: 'Conclusie', selected: 'Q', options: formulas.slice(3).map(f => f.label) },
        ],
        get rows() {
            const selected = this.settings.map(s => formulas.find(f => f.label === s.selected));
            return [[true, true], [true, false], [false, true], [false, false]].map(([p, q]) => {
                const [a, b, conclusion] = selected.map(f => f.test(p, q));
                return { values: [p, q, a, b, conclusion], possible: a && b, counter: a && b && !conclusion };
            });
        },
        get verdict() {
            const rows = this.rows;
            const count = rows.filter(row => row.counter).length;
            if (count === 1) return 'Ongeldig. De gemarkeerde rij geeft een tegenvoorbeeld.';
            if (count > 1) return 'Ongeldig. Beide gemarkeerde rijen geven een tegenvoorbeeld.';
            if (!rows.some(row => row.possible)) return 'Geldig. In geen enkele rij zijn beide premissen tegelijk waar.';
            return 'Geldig. In elke rij met twee ware premissen is de conclusie waar.';
        },
    };
}
