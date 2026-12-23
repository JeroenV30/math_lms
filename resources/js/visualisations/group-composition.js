const formatter = new Intl.NumberFormat('nl-NL', { maximumFractionDigits: 2 });

export function groupComposition({ low, high, reference } = {}) {
    const values = [low, high, reference].map(n => n === '' || n == null ? NaN : Number(n));
    if (!values.every(x => Number.isFinite(x) && x >= 0 && x <= 100)) return { valid: false };

    const [first, second, fixed] = values;
    const average = share => (first * (100 - share) + second * share) / 100;
    return {
        valid: true,
        share: 50,
        fmt: n => formatter.format(n),
        get groups() {
            return [this.share, fixed].map((share, i) => ({
                name: i ? 'B' : 'A', share, average: average(share),
            }));
        },
        get difference() { return average(this.share) - average(fixed); },
    };
}
