const formatter = new Intl.NumberFormat('nl-NL', { style: 'percent', maximumFractionDigits: 2 });

export function genotypeFrequency() {
    return {
        percent: 50,
        fmt: n => formatter.format(n),
        get p() { return this.percent / 100; },
        get q() { return (100 - this.percent) / 100; },
        get frequencies() { return [this.p ** 2, 2 * this.p * this.q, this.q ** 2]; },
        get x() { return 56 + 2.8 * this.percent; },
        get indicators() {
            return this.frequencies.map((value, i) => {
                const y = 206 - 180 * value;
                const color = ['var(--widget-accent)', '#92620d', '#08665d'][i];
                return `<circle cx="${this.x}" cy="${y}" r="${7 - i}" fill="${color}" stroke="white" stroke-width="1.5"/>`;
            }).join('');
        },
    };
}
