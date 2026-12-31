// Een ideale aandrijving verplaatst zich per stap over K maal de gemeten fout.
// Reken door met de werkelijke posities, rond alleen af voor weergave.
const formatter = new Intl.NumberFormat('nl-NL', { maximumFractionDigits: 6 });
const x = step => 48 + step * 56;

export function positionControl() {
    return {
        gain: 0.5,
        step: 1,
        target: 10,
        fmt: n => formatter.format(n),
        get positions() {
            const values = [0];
            for (let i = 0; i < 6; i++) {
                values.push(values[i] + this.gain * (this.target - values[i]));
            }
            return values;
        },
        get before() { return this.positions[this.step - 1]; },
        get error() { return this.target - this.before; },
        get change() { return this.gain * this.error; },
        get after() { return this.positions[this.step]; },
        get svg() {
            // Vaste schaal per bereik, ook als je naar een andere stap gaat.
            const span = this.gain > 2 ? 30 : 10;
            const y = value => 116 - 96 * (value - this.target) / span;
            let out = '';
            for (let j = -2; j <= 2; j++) {
                const value = this.target + j * span / 2;
                out += `<path d="M48 ${y(value)}H394" stroke="#cbd5e1"/>
                    <text x="36" y="${y(value) + 5}" text-anchor="end">${value}</text>`;
            }
            out += '<path d="M48 20V212" stroke="#64748b"/><path d="M48 116H394" stroke="#92620d" stroke-dasharray="6 4" stroke-width="2"/>';
            const points = this.positions.map((value, i) => [x(i), y(value)]);
            out += `<polyline points="${points.join(' ')}" fill="none" stroke="var(--widget-accent)" stroke-width="2.5"/>`;
            points.forEach(([cx, cy], i) => {
                out += `<circle cx="${cx}" cy="${cy}" r="5" fill="var(--widget-accent)" stroke="white"/>
                    <text x="${cx}" y="237" text-anchor="middle">${i}</text>`;
                if (i === this.step) out += `<circle cx="${cx}" cy="${cy}" r="9" stroke="#13241f" stroke-width="2" fill="none"/>`;
            });
            return out;
        },
    };
}
