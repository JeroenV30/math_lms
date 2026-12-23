const formatter = new Intl.NumberFormat('nl-NL', { maximumFractionDigits: 2 });

export function supplyGap({ demand, wind, hours, store, limits } = {}) {
    const read = value => String(value).split(';').map(n => n.trim() === '' ? NaN : Number(n));
    const energy = read(store);
    const capacity = read(limits);
    demand = Number(demand);
    hours = Number(hours);
    if (!Number.isInteger(demand) || demand <= 0 || !Number.isInteger(hours) || hours <= 0 ||
        !Number.isInteger(Number(wind)) || Number(wind) < 0 || Number(wind) > demand ||
        energy.length !== 3 || capacity.length !== 3 ||
        ![...energy, ...capacity].every(n => Number.isFinite(n) && n >= 0)) return { valid: false };

    return {
        valid: true,
        demand,
        hours,
        wind: Number(wind),
        fmt: n => formatter.format(n),
        get options() {
            return energy.map((available, i) => {
                const battery = Math.min(this.demand - this.wind, available / hours);
                const needed = this.demand - this.wind - battery;
                const imported = Math.min(capacity[i], needed);
                const gap = Math.max(0, needed - imported);
                return { name: 'ABC'[i], battery, imported, gap, missing: gap * hours };
            });
        },
    };
}
