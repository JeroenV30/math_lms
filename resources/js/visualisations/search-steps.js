// Tel bekeken elementen. Lineair zoeken benut ook dat de lijst oplopend is.
export function searchTrace(values, target, binary) {
    const trace = [];
    let left = 0;
    let right = values.length - 1;
    while (left <= right) {
        const index = binary ? Math.floor((left + right) / 2) : left;
        const value = values[index];
        const found = value === target;
        if (value < target) left = index + 1;
        if (value > target) right = index - 1;
        trace.push({ index, value, left, right, found });
        if (found) break;
    }
    return trace;
}

export function searchSteps() {
    return {
        values: [2, 5, 7, 10, 14, 18, 19, 23, 26, 28, 33, 39, 41, 46, 49],
        target: 49,
        step: 0,
        get searches() {
            return ['Lineair', 'Binair'].map((name, i) => {
                const trace = searchTrace(this.values, this.target, i === 1);
                const count = Math.min(this.step, trace.length);
                const probe = trace[count - 1];
                const done = count === trace.length;
                const status = done ? (probe.found ? 'Gevonden' : 'Ontbreekt') : 'Bezig';
                return {
                    name, count, done, status, probe,
                    path: trace.slice(0, count).map(p => p.value).join(' → '),
                };
            });
        },
        get finished() { return this.searches.every(s => s.done); },
        next() { if (!this.finished) this.step++; },
        previous() { if (this.step > 0) this.step--; },
        state(search, index) {
            if (!search.probe) return 'open';
            if (index === search.probe.index) return search.probe.found ? 'found' : 'checked';
            if (search.done || index < search.probe.left || index > search.probe.right) return 'out';
            return 'open';
        },
    };
}
