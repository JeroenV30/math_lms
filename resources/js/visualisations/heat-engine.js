const value = new Intl.NumberFormat('nl-NL', { maximumFractionDigits: 2 });

export function heatEngine() {
    return {
        hot: 600,
        cold: 300,
        requested: 400,
        input: 1000,
        format: n => value.format(n),
        get limit() { return (this.hot - this.cold) / this.hot; },
        get maxWork() { return this.input * this.limit; },
        get minHeat() { return this.input * this.cold / this.hot; },
        // Vergelijk gehele producten. Een afgeronde grens kan een onhaalbaar doel haalbaar doen lijken.
        get comparison() {
            return Math.sign(this.requested * this.hot - this.input * (this.hot - this.cold));
        },
        get verdict() {
            if (this.comparison > 0) return 'Boven de grens. De gevraagde arbeid is onmogelijk.';
            if (this.comparison === 0) return 'Precies op de grens. Alleen een omkeerbare cyclus haalt dit doel.';
            return 'Onder de grens. Of een echte motor dit haalt, hangt ook af van de verliezen.';
        },
    };
}
