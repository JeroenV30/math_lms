const numbers = value => String(value ?? '').split(';').map(n => n.trim() ? Number(n.replace(',', '.')) : NaN);
const formatter = new Intl.NumberFormat('nl-NL', { maximumFractionDigits: 2 });

export function rateComparison({ times, a, b } = {}) {
    const t = numbers(times);
    const series = [numbers(a), numbers(b)];
    const valid = t.length >= 2 && t.every((x, i) => Number.isFinite(x) && (!i || x > t[i - 1]))
        && series.every(row => row.length === t.length && row.every(Number.isFinite));
    if (!valid) return { valid: false };

    // De verticale schaal blijft bij aftrek van de beginwaarde gelijk.
    const all = series.flatMap(row => [...row, ...row.map(n => n - row[0])]);
    const min = Math.min(0, ...all);
    const max = Math.max(0, ...all);
    const rough = (max - min || 1) / 5;
    const power = 10 ** Math.floor(Math.log10(rough));
    const step = [1, 2, 5, 10].map(n => n * power).find(n => n >= rough);
    const floor = Math.floor(min / step);
    const ceiling = Math.max(floor + 1, Math.ceil(max / step));
    const x = i => 45 + 390 * (t[i] - t[0]) / (t.at(-1) - t[0]);
    const y = value => 20 + 190 * (ceiling - value / step) / (ceiling - floor);

    return {
        valid, times: t, start: 0, end: Math.min(2, t.length - 1), subtract: false,
        fmt: n => formatter.format(n),
        get duration() { return t[this.end] - t[this.start]; },
        increase(i) { return series[i][this.end] - series[i][this.start]; },
        rate(i) { return this.increase(i) / this.duration; },
        get svg() {
            let out = `<rect x="${x(this.start)}" width="${x(this.end) - x(this.start)}" y="20" height="190" fill="#eaf0ff"/>`;
            for (let k = floor; k <= ceiling; k++) {
                const h = y(k * step);
                out += `<path d="M45 ${h}H435" stroke="${k ? '#cbd5e1' : '#64748b'}"/>
                    <text x="35" y="${h + 5}" text-anchor="end">${this.fmt(k * step)}</text>`;
            }
            t.forEach((time, i) => {
                out += `<path d="M${x(i)} 20V210" stroke="#cbd5e1"/>
                    <text x="${x(i)}" y="234" text-anchor="middle">${this.fmt(time)}</text>`;
            });
            series.forEach((row, i) => {
                const coords = row.map((v, j) => [x(j), y(v - (this.subtract ? row[0] : 0))]);
                const color = i ? '#92620d' : 'var(--widget-accent)';
                out += `<polyline points="${coords.join(' ')}" fill="none" stroke="${color}" stroke-width="2.5" ${i ? 'stroke-dasharray="6 4"' : ''}/>`;
                for (const [cx, cy] of coords) {
                    out += i
                        ? `<path d="M${cx} ${cy - 6}l6 6 -6 6 -6 -6Z" fill="${color}" stroke="white"/>`
                        : `<circle cx="${cx}" cy="${cy}" r="5" fill="${color}" stroke="white"/>`;
                }
            });
            return out;
        },
    };
}
