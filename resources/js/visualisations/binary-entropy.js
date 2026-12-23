const formatter = new Intl.NumberFormat('nl-NL', { maximumFractionDigits: 3 });

export function entropy(p) {
    if (p === 0 || p === 1) return 0;
    return -p * Math.log2(p) - (1 - p) * Math.log2(1 - p);
}

export function binaryEntropy() {
    return {
        percent: 50,
        fmt: x => formatter.format(x),
        curve: Array.from({ length: 101 }, (_, i) => (36 + 2.4 * i) + ',' + (158 - 130 * entropy(i / 100))).join(' '),
        get average() { return entropy(this.percent / 100); },
    };
}
