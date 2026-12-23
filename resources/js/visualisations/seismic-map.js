// Kaartcoördinaten in km. Alle assen en stralen delen dezelfde schaal.
export function seismicMap({ a, b, c, factor } = {}) {
    const kmPerSecond = Number(factor);
    const stations = [a, b, c].map(s => String(s ?? '').split(';').map(v => v.trim() ? Number(v) : NaN));
    if (!(kmPerSecond > 0 && kmPerSecond <= 100) || stations.some(s =>
        s.length !== 3 || !s.every(Number.isFinite) || Math.abs(s[0]) > 5000 ||
        Math.abs(s[1]) > 5000 || s[2] <= 0 || s[2] > 100)) return { valid: false };

    const radii = stations.map(([, , seconds]) => seconds * kmPerSecond);
    const limits = axis => [
        Math.min(...stations.map((s, i) => s[axis] - radii[i] - kmPerSecond * (i === 2 ? 14 : 1))),
        Math.max(...stations.map((s, i) => s[axis] + radii[i] + kmPerSecond * (i === 2 ? 14 : 1))),
    ];
    const [left, right] = limits(0);
    const [bottom, top] = limits(1);
    const scale = 302 / Math.max(right - left, top - bottom);
    const fmt = n => new Intl.NumberFormat('nl-NL', { maximumFractionDigits: 2 }).format(n);
    return {
        valid: true,
        third: false,
        bands: false,
        errorC: 1,
        fmt,
        margin(i) { return this.bands ? kmPerSecond * (i === 2 ? this.errorC : 1) : 0; },
        range(i) {
            return [Math.max(0, radii[i] - this.margin(i)), radii[i] + this.margin(i)];
        },
        distance(i) {
            const [min, max] = this.range(i);
            return (min === max ? fmt(min) : fmt(min) + '–' + fmt(max)) + ' km';
        },
        get map() {
            let arcs = '', dots = '';
            const colors = ['#204bad', '#9c4110', '#007268'];
            const bar = 10 ** Math.floor(Math.log10(80 / scale));
            const length = [5, 2, 1].find(n => n * bar * scale <= 80) * bar;
            for (let i = 0; i < (this.third ? 3 : 2); i++) {
                const [east, north] = stations[i];
                const x = 186 + (east - (left + right) / 2) * scale;
                const y = 172 - (north - (bottom + top) / 2) * scale;
                const pos = `cx="${x}" cy="${y}"`;
                const [min, max] = this.range(i);
                if (max > min) {
                    arcs += `<circle ${pos} r="${(min + max) * scale / 2}" fill="none" stroke="${colors[i]}" stroke-opacity="0.24" stroke-width="${(max - min) * scale}"/>`;
                }
                arcs += `<circle ${pos} r="${radii[i] * scale}" fill="none" stroke="${colors[i]}" stroke-width="2"/>`;
                dots += `<circle ${pos} r="4" fill="${colors[i]}"/><text x="${x + 7}" y="${y - 6}" fill="${colors[i]}" stroke="white" stroke-width="3" paint-order="stroke">${'ABC'[i]}</text>`;
            }
            return arcs + dots + `<path d="M22 339v5h${length * scale}v-5" fill="none" stroke="#334155" stroke-width="2"/>
                <text x="22" y="334">${fmt(length)} km</text>`;
        },
    };
}
