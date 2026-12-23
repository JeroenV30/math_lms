const formatter = new Intl.NumberFormat('nl-NL', { maximumFractionDigits: 2 });

export function groupRates({ a, b, na, nb } = {}) {
    const counts = [Number(a), Number(b)];
    const sizes = [Number(na), Number(nb)];
    if (![...counts, ...sizes].every(n => Number.isSafeInteger(n) && n > 0)) return { valid: false };

    return {
        valid: true,
        base: 0,
        fmt: n => formatter.format(n),
        get groups() {
            const values = counts.map((n, i) => this.base ? n * this.base / sizes[i] : n);
            const max = Math.max(...values);
            return values.map((value, i) => ({
                label: i ? 'B' : 'A',
                count: counts[i],
                size: sizes[i],
                value,
                width: value / max * 100 + '%',
            }));
        },
        get ratio() {
            const [first, second] = this.groups;
            return first.value / second.value;
        },
    };
}
