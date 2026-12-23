const formatter = new Intl.NumberFormat('nl-NL', { maximumFractionDigits: 1 });

export function woodCarbon() {
    return {
        dryMass: 30,
        share: 50,
        get carbon() { return this.dryMass * this.share / 100; },
        get carbonDioxide() { return this.carbon * 44 / 12; },
        format(mass) { return formatter.format(mass) + ' kg'; },
        width(mass) { return mass * 2.4; },
    };
}
