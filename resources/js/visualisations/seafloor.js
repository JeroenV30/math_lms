// Afstanden vanaf de rugas. 1 cm/jaar komt overeen met 10 km per miljoen jaar.
const formatter = new Intl.NumberFormat('nl-NL');
export function seafloor() {
    return {
        west: 2,
        east: 2,
        age: 6,
        fmt: n => formatter.format(n),
        get westKm() { return this.age * this.west * 10; },
        get eastKm() { return this.age * this.east * 10; },
        get speed() { return this.west + this.east; },
        get span() { return this.westKm + this.eastKm; },
        // Eén strook per miljoen jaar. De tijd loopt vanaf de as naar buiten.
        get bands() {
            let svg = '';
            for (let i = 0; i < this.age; i++) {
                const fill = i % 2 ? '#579d99' : '#a9dbd5';
                for (const rate of [-this.west, this.east]) {
                    const x = 186 + (i + (rate < 0 ? 1 : 0)) * rate * 4;
                    svg += `<rect x="${x}" y="42" width="${Math.abs(rate) * 4}" height="48" fill="${fill}"/>`;
                }
            }
            return svg;
        },
    };
}
