const formatter = new Intl.NumberFormat('nl-NL', { maximumSignificantDigits: 4 });

// Alle grootheden zijn verhoudingen tot de zon. Op de horizontale as
// neemt T naar rechts af. De verticale as toont log10(L).
export function stellarRadius() {
    const x = t => 68 + (4 - t) * 80;
    const y = exponent => 126 - 26 * exponent;
    return {
        temperature: 1,
        exponent: 0,
        fmt: n => formatter.format(n),
        get luminosity() { return 10 ** this.exponent; },
        get radius() { return Math.sqrt(this.luminosity) / this.temperature ** 2; },
        get x() { return x(this.temperature); },
        get y() { return y(this.exponent); },
        solarRadiusCurve: Array.from({ length: 141 }, (_, i) => {
            const t = 4 - i / 40;
            return `${x(t)},${y(4 * Math.log10(t))}`;
        }).join(' '),
    };
}
