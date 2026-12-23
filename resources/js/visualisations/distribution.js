export function distribution({ equal, first, second } = {}) {
    const values = [equal, first, second].map(v => /^\d+$/.test(String(v)) ? Number(v) : NaN);
    if (!values.every(v => Number.isInteger(v) && v >= 0 && v <= 12)) return { valid: false };
    const [base, one, two] = values;
    return {
        valid: true,
        base,
        scores: [one, two],
        get options() {
            return [[base, base], this.scores].map(([a, b], i) => ({
                name: i === 0 ? 'A' : 'B',
                scores: [a, b],
                total: a + b,
                lowest: Math.min(a, b),
            }));
        },
    };
}
