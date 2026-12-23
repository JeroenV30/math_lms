const formatter = new Intl.NumberFormat('nl-NL', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

export function lorenzCurve() {
    return {
        gap: 5,
        get shares() { return [-2, -1, 0, 1, 2].map(n => 20 + n * this.gap); },
        get cumulative() {
            const sums = [0];
            for (const share of this.shares) sums.push(sums.at(-1) + share);
            return sums;
        },
        get points() {
            return this.cumulative.map((s, i) => (54 + i * 50) + ',' + (278 - s * 2.5)).join(' ');
        },
        get gini() {
            // Eén min tweemaal de oppervlakte onder de curve, op de eenheidsschaal.
            const y = this.cumulative;
            const doubleArea = y.slice(1).reduce((sum, next, i) => sum + y[i] + next, 0);
            return (500 - doubleArea) / 500;
        },
        get coefficient() { return formatter.format(this.gini); },
    };
}
