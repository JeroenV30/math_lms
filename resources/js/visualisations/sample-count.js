const formatter = new Intl.NumberFormat('nl-NL', { maximumFractionDigits: 2 });

// Exacte binomiale kansen, zonder simulatie. De verhouding tussen twee
// opeenvolgende kansen voorkomt het uitrekenen van faculteiten.
export function sampleCount({ chance = 0.25 } = {}) {
    const p = Number(chance);
    if (![0.25, 0.5, 0.75].includes(p)) return { valid: false };
    const tables = new Map([4, 16, 64].map(n => {
        const values = [(1 - p) ** n];
        for (let k = 1; k <= n; k++) {
            values.push(values[k - 1] * (n - k + 1) / k * p / (1 - p));
        }
        return [n, values];
    }));
    return {
        valid: true,
        n: 4,
        k: 4 * p,
        percent(value) {
            if (value > 0 && value < 0.0001) return '< 0,01%';
            return formatter.format(value * 100) + '%';
        },
        setSize(n) {
            this.n = n;
            this.k = this.expected;
        },
        get expected() { return this.n * p; },
        get probabilities() { return tables.get(this.n); },
        get probability() { return this.probabilities[this.k]; },
        get bars() {
            const step = 288 / this.n;
            const width = Math.min(24, step * 0.82);
            return this.probabilities.map((value, i) => {
                const x = 56 + step * i;
                const y = 178 - 300 * value;
                const color = this.k === i ? '#a34415' : '#3558bc';
                return `<rect x="${x - width / 2}" y="${y}" width="${width}" height="${178 - y}" fill="${color}"/>`;
            }).join('');
        },
        get selectedX() { return 56 + 288 * this.k / this.n; },
    };
}
