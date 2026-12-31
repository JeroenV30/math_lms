const groups = [1, 2, 13, 14, 15, 16, 17, 18];
const value = new Intl.NumberFormat('nl-NL', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
const change = new Intl.NumberFormat('nl-NL', { signDisplay: 'exceptZero', minimumFractionDigits: 2, maximumFractionDigits: 2 });
const x = i => 48 + i * 44;
const y = energy => 220 - 8 * energy;

export function ionisation({ pairs = '' } = {}) {
    const rows = pairs.split(';').map(pair => pair.split(','));
    if (rows.length !== groups.length || rows.some(row => row.length !== 4
        || ![row[0], row[2]].every(s => /^[A-Z][a-z]?$/.test(s))
        || ![row[1], row[3]].every(v => Number(v) > 0 && Number(v) <= 25))) return { valid: false };

    return {
        valid: true,
        selected: 2,
        columns: rows.map(([a, first, b, second], i) => ({
            group: groups[i], symbols: [a, b], energies: [Number(first), Number(second)],
        })),
        get column() { return this.columns[this.selected]; },
        fmt: n => value.format(n),
        difference(row) {
            if (this.selected === 0) return 'Begin van de periode';
            const previous = this.columns[this.selected - 1];
            const delta = this.column.energies[row] - previous.energies[row];
            return change.format(delta) + ' eV t.o.v. ' + previous.symbols[row];
        },
        get svg() {
            let out = `<rect x="${x(this.selected) - 18}" y="10" width="36" height="242" rx="6" fill="#e1e9ff"/>`;
            for (let e = 0; e <= 25; e += 5) {
                out += `<path d="M28 ${y(e)}H378" stroke="#cbd5e1"/>
                    <text x="21" y="${y(e) + 5}" text-anchor="end">${e}</text>`;
            }
            groups.forEach((g, i) => {
                out += `<text x="${x(i)}" y="243" text-anchor="middle">${g}</text>`;
            });
            this.columns.forEach((column, i) => {
                const [a, b] = column.energies.map(y);
                out += `<rect x="${x(i) - 13}" y="${a}" width="12" height="${220 - a}" rx="2" fill="var(--widget-accent)"/>
                        <rect x="${x(i) + 1}" y="${b}" width="12" height="${220 - b}" fill="#92620d"/>`;
            });
            return out;
        },
    };
}
