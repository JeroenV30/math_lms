const formatter = new Intl.NumberFormat('nl-NL', { maximumFractionDigits: 2 });

export function marketShift({ intercept, slope } = {}) {
    const start = Number(intercept);
    const step = Number(slope);
    if (!Number.isSafeInteger(step) || step < 1 || step > 100 || !Number.isSafeInteger(start) ||
        start < 10 * step || start > 100 * step) return { valid: false };

    return {
        valid: true,
        demand: 0,
        supply: 0,
        step,
        limit: step * 4,
        fmt: n => formatter.format(n),
        get initial() { return start / (2 * step); },
        get price() { return this.initial + (this.demand - this.supply) / (2 * step); },
        requested(p) { return start + this.demand - step * p; },
        offered(p) { return this.supply + step * p; },
        get quantity() { return this.offered(this.price); },
        get upper() { return this.initial + 3; },
        get lower() { return this.initial - 3; },
        get maxQuantity() { return start / 2 + 8 * step; },
        x(q) { return 45 + 270 * q / this.maxQuantity; },
        y(p) { return 29 + 32 * (this.upper - p); },
        line(f) {
            return [this.upper, this.lower].map(p => this.x(f.call(this, p)) + ',' + this.y(p)).join(' ');
        },
    };
}
