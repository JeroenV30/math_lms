// Spiegelafstand c × 1 ns. Beide tekeningen gebruiken dezelfde schaal.
// De schuif volgt dezelfde fractie van de heen- en terugweg in beide stelsels.
const separation = 48;
const base = 40;
const formatter = new Intl.NumberFormat('nl-NL', { maximumFractionDigits: 3 });

export function lightClock() {
    return {
        beta: 0.6,
        phase: 0.5,
        fmt: n => formatter.format(n),
        get gamma() { return 1 / Math.sqrt(1 - this.beta ** 2); },
        get elapsed() { return 2 * this.phase; },
        get labElapsed() { return this.elapsed * this.gamma; },
        get distance() { return 2 * this.gamma * this.beta * separation; },
        get labX() { return base + this.phase * this.distance; },
        get height() { return separation * (1 - Math.abs(1 - 2 * this.phase)); },
        get path() {
            return `M${base} 176 L${base + this.distance / 2} 128 L${base + this.distance} 176`;
        },
    };
}
