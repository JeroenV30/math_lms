const numbers = s => String(s ?? '').split(';').map(x => x.trim() ? Number(x.replace(',', '.')) : NaN);
const formatter = new Intl.NumberFormat('nl-NL', { maximumFractionDigits: 4 });

// De assen blijven vast terwijl de afstandsschaal van de steekproef verandert.
// De kleinste-kwadratenlijn door de oorsprong heeft helling Σ(dv) / Σ(d²).
export function distanceScale({ d, v } = {}) {
    const distances = numbers(d);
    const speeds = numbers(v);
    if (distances.length < 2 || distances.length !== speeds.length ||
        !distances.every(x => x > 0 && x <= 2) ||
        !speeds.every(y => y >= -300 && y <= 1200)) return { valid: false };

    const sum = f => distances.reduce((total, x, i) => total + f(x, speeds[i]), 0);
    const slope = sum((x, y) => x * y) / sum(x => x * x);
    const x = n => 56 + n * 68;
    const y = n => 202 - n * 0.15;
    return {
        valid: true,
        factor: 1,
        index: 1,
        count: distances.length,
        fmt: n => formatter.format(n),
        get distance() { return distances[this.index - 1] * this.factor; },
        get speed() { return speeds[this.index - 1]; },
        get slope() { return slope / this.factor; },
        get line() {
            const end = Math.min(4, this.slope === 0 ? 4 : (this.slope > 0 ? 1200 : -300) / this.slope);
            return `M56 202L${x(end)} ${y(end * this.slope)}`;
        },
        get dots() {
            return distances.map((n, i) =>
                `<circle cx="${x(n * this.factor)}" cy="${y(speeds[i])}" r="3.5"/>`
            ).join('');
        },
        get selectedX() { return x(this.distance); },
        get selectedY() { return y(this.speed); },
    };
}
