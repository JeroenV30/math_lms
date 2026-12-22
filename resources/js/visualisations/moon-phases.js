const phases = [
    'Nieuwe maan', 'Wassende sikkel', 'Eerste kwartier', 'Wassende maan',
    'Volle maan', 'Afnemende maan', 'Laatste kwartier', 'Afnemende sikkel',
];
const decimal = new Intl.NumberFormat('nl-NL', { maximumFractionDigits: 1 });

export function moonPhases({ angle = 60 } = {}) {
    const start = Number(angle);
    return {
        angle: Number.isFinite(start) ? Math.min(360, Math.max(0, Math.round(start / 5) * 5)) : 60,
        get radians() { return this.angle * Math.PI / 180; },
        get phase() {
            const quarter = this.angle / 90;
            return phases[(2 * Math.floor(quarter) + (Number.isInteger(quarter) ? 0 : 1)) % 8];
        },
        get illuminated() { return (1 - Math.cos(this.radians)) / 2; },
        get percentage() { return decimal.format(this.illuminated * 100) + '%'; },
        get days() { return decimal.format(this.angle / 360 * 29.53); },

        // Bovenaanzicht met de zon rechts. De positieve y-richting van SVG wijst omlaag.
        get x() { return 76 * Math.cos(this.radians); },
        get y() { return -76 * Math.sin(this.radians); },

        // Vanaf de aarde is de grens tussen dag en nacht een halve ellips.
        // Teken de verlichte zijde rechts en spiegel de schijf na volle maan.
        get lightPath() {
            if (this.angle === 0 || this.angle === 360) return '';
            const radius = 72;
            const width = radius * Math.cos(this.radians);
            const boundary = Math.abs(width) < 1e-8
                ? `L0 -${radius}`
                : `A${Math.abs(width)} ${radius} 0 0 ${width < 0 ? 1 : 0} 0 -${radius}`;
            return `M0 -${radius} A${radius} ${radius} 0 0 1 0 ${radius} ${boundary} Z`;
        },
    };
}
