const degrees = new Intl.NumberFormat('nl-NL', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

export function climateWindow({ first, values } = {}) {
    const year = Number(first);
    const data = String(values ?? '').split(';').map(s => s.trim() ? Number(s.replace(',', '.')) : NaN);
    if (!Number.isInteger(year) || year < 1 || year + data.length > 10000 ||
        data.length < 30 || data.length > 200 || data.some(v => !Number.isFinite(v) || Math.abs(v) > 10)) {
        return { valid: false };
    }

    const low = Math.min(-1, Math.floor(Math.min(...data) * 2)) / 2;
    const high = Math.max(1, Math.ceil(Math.max(...data) * 2)) / 2;
    const dx = 312 / data.length;
    const x = i => 48 + i * dx;
    const y = t => 14 + (high - t) * 168 / (high - low);
    return {
        valid: true,
        first: year,
        last: year + data.length - 1,
        start: year,
        years: 30,
        get end() { return this.start + this.years - 1; },
        setYears(n) {
            this.years = n;
            this.start = Math.min(this.start, this.last - n + 1);
        },
        get average() {
            const i = this.start - year;
            return data.slice(i, i + this.years).reduce((a, b) => a + b, 0) / this.years;
        },
        get label() {
            return this.years === 1 ? String(this.start) : `${this.start}–${this.end}`;
        },
        get temperature() {
            const rounded = Math.round(Math.abs(this.average) * 100 + 1e-8) * Math.sign(this.average);
            return degrees.format(rounded / 100 || 0) + ' °C';
        },
        get svg() {
            const left = x(this.start - year);
            let out = `<rect x="${left}" y="14" width="${this.years * dx}" height="168" fill="#ddf3ef"/>`;
            for (let t = low; t <= high; t += high - low <= 3 ? 0.5 : Math.ceil((high - low) / 5)) {
                out += `<path d="M48 ${y(t)}H360" stroke="${t === 0 ? '#637483' : '#cbd5e1'}"/>
                    <text x="40" y="${y(t) + 5}" text-anchor="end">${String(t).replace('.', ',')}</text>`;
            }
            const points = data.map((v, i) => `${x(i + 0.5)},${y(v)}`).join(' ');
            out += `<polyline points="${points}" fill="none" stroke="#3855ad" stroke-width="2"/>
                <text x="${x(0.5)}" y="205" text-anchor="middle">${year}</text>
                <text x="${x(data.length - 0.5)}" y="205" text-anchor="middle">${this.last}</text>`;
            const h = y(this.average);
            return out + (this.years === 1
                ? `<circle cx="${left + dx / 2}" cy="${h}" r="5" fill="#a94512" stroke="white"/>`
                : `<path d="M${left} ${h}h${dx * this.years}" stroke="#a94512" stroke-width="4"/>`);
        },
    };
}
