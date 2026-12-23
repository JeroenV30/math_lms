const plans = {
    court: { floors: 2, built: (x, y) => x === 0 || y === 0 || x === 5 || y === 5 },
    rows: { floors: 4, built: (x, y) => x < 5 && (y === 1 || y === 4) },
    tower: { floors: 10, built: (x, y) => x >= 2 && x <= 3 && y >= 2 && y <= 3 },
};

export function cityBlock() {
    return {
        plan: 'court',
        get cells() {
            return Array.from({ length: 36 }, (_, i) => plans[this.plan].built(i % 6, Math.floor(i / 6)));
        },
        get floors() { return plans[this.plan].floors; },
        get footprint() { return this.cells.filter(Boolean).length * 100; },
        get openArea() { return this.cells.length * 100 - this.footprint; },
        get total() { return this.footprint * this.floors; },
        area(number) { return number.toLocaleString('nl-NL') + ' m²'; },
    };
}
