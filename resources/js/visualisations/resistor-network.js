const formatter = new Intl.NumberFormat('nl-NL', { maximumFractionDigits: 2 });

export function resistorNetwork() {
    return {
        parallel: false,
        voltage: 6,
        r1: 200,
        r2: 400,
        fmt: n => formatter.format(n),
        get resistance() {
            return this.parallel ? (this.r1 * this.r2) / (this.r1 + this.r2) : this.r1 + this.r2;
        },
        // Stromen in mA, spanningen in V en vermogens in mW.
        get total() { return 1000 * this.voltage / this.resistance; },
        get rows() {
            const resistors = [this.r1, this.r2].map(r => {
                const voltage = this.parallel ? this.voltage : this.total * r / 1000;
                const current = this.parallel ? 1000 * this.voltage / r : this.total;
                return { voltage, current, power: voltage * current };
            });
            return [...resistors, { voltage: this.voltage, current: this.total, power: this.voltage * this.total }];
        },
    };
}
