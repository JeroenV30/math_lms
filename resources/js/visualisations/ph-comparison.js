const ph = new Intl.NumberFormat('nl-NL', { minimumFractionDigits: 1, maximumFractionDigits: 1 });
const factor = new Intl.NumberFormat('nl-NL', { maximumSignificantDigits: 4 });

export function phComparison() {
    return {
        a: 3,
        b: 6,
        fmt: n => ph.format(n),
        get difference() {
            // De schuiven hebben stappen van 0,1. Rond de stapafstand af
            // voordat deze als exponent wordt gebruikt.
            return Math.round((this.b - this.a) * 10) / 10;
        },
        get ratio() { return 10 ** this.difference; },
        get larger() { return this.difference > 0 ? 'A' : 'B'; },
        get smaller() { return this.difference > 0 ? 'B' : 'A'; },
        get factor() { return factor.format(10 ** Math.abs(this.difference)); },
        width(sample) {
            return 100 * Math.min(1, sample === 'a' ? this.ratio : 1 / this.ratio) + '%';
        },
    };
}
