// Twee even grote golven met gelijke frequentie en tegengestelde
// voortplantingsrichting. Afstanden in golflengten, tijd in perioden.
const tau = 2 * Math.PI;
const x = distance => 45 + 176 * distance;
const y = value => 109 - 46 * value;
const formatter = new Intl.NumberFormat('nl-NL', { maximumFractionDigits: 3 });

export function standingWave() {
    return {
        time: 0,
        distance: 0.25,
        showParts: true,
        fmt: n => formatter.format(Math.abs(n) < 0.0005 ? 0 : n),
        values(d) {
            const right = Math.sin(tau * (d - this.time));
            const left = Math.sin(tau * (d + this.time));
            return [right, left, right + left];
        },
        get reading() { return this.values(this.distance); },
        get svg() {
            let out = '';
            for (let k = -2; k <= 2; k++) {
                out += `<path d="M45 ${y(k)}H397" stroke="${k ? '#d5dce5' : '#64748b'}"/>
                    <text x="34" y="${y(k) + 5}" text-anchor="end">${k}</text>`;
            }
            for (let j = 0; j <= 4; j++) {
                const px = x(j / 2);
                out += `<path d="M${px} 17V201" stroke="#cbd5e1" stroke-dasharray="4 4"/>
                    <text x="${px}" y="226" text-anchor="middle">${this.fmt(j / 2)}</text>`;
            }
            const samples = Array.from({ length: 161 }, (_, i) => this.values(i / 80));
            const curve = (index, color, dash) => {
                const points = samples.map((v, i) => [x(i / 80), y(v[index]).toFixed(2)]);
                return `<polyline points="${points.join(' ')}" fill="none" stroke="${color}"
                    stroke-width="${dash ? 2 : 3.5}" stroke-dasharray="${dash || 'none'}"/>`;
            };
            if (this.showParts) out += curve(0, '#92620d', '9 4') + curve(1, '#076e62', '3 10');
            out += curve(2, 'var(--widget-accent)', '');
            const px = x(this.distance);
            return out + `<path d="M${px} 12V206" stroke="#13241f" stroke-width="1.5"/>
                <circle cx="${px}" cy="${y(this.reading[2])}" r="6" fill="#13241f" stroke="white" stroke-width="2"/>`;
        },
    };
}
