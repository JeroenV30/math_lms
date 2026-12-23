const a = 151;
const cx = 180, cy = 165;
const degrees = new Intl.NumberFormat('nl-NL', { maximumFractionDigits: 1 });
const eccentricity = new Intl.NumberFormat('nl-NL', { minimumFractionDigits: 2 });

// Los E − e sin(E) = M op. De afgeleide is positief voor de getoonde ellipsen.
function anomaly(mean, e) {
    let E = mean;
    for (let i = 0; i < 12; i++) {
        const correction = (E - e * Math.sin(E) - mean) / (1 - e * Math.cos(E));
        E -= correction;
        if (Math.abs(correction) < 1e-12) break;
    }
    return E;
}

export function orbitSectors() {
    return {
        e: 0.6,
        percent: 10,
        get eccentricity() { return eccentricity.format(this.e); },
        get b() { return a * Math.sqrt(1 - this.e ** 2); },
        get sun() { return cx + a * this.e; },
        sector(near) {
            // Door de symmetrie is één eindpunt per perk genoeg.
            const half = Math.PI * this.percent / 100;
            const E = anomaly(near ? half : Math.PI - half, this.e);
            const x = cx + a * Math.cos(E);
            const dy = this.b * Math.sin(E);
            const angle = 2 * Math.atan2(dy, near ? x - this.sun : this.sun - x);
            const large = Math.abs(E - (near ? 0 : Math.PI)) > Math.PI / 2 ? 1 : 0;
            return {
                x, dy, angle,
                label: degrees.format(angle * 180 / Math.PI) + '°',
                path: `M${this.sun} ${cy} L${x} ${cy - dy} A${a} ${this.b} 0 ${large} ${near ? 1 : 0} ${x} ${cy + dy} Z`,
            };
        },
        get near() { return this.sector(true); },
        get far() { return this.sector(false); },
    };
}
