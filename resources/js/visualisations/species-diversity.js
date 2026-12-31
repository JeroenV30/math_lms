const formatter = new Intl.NumberFormat('nl-NL', { style: 'percent', maximumFractionDigits: 2 });

export function speciesDiversity() {
    return {
        shift: 0,
        get counts() {
            const rest = 25 - this.shift;
            return [25 + 3 * this.shift, rest, rest, rest];
        },
        get richness() { return this.counts.filter(n => n > 0).length; },
        // Twee onafhankelijke trekkingen met teruglegging uit de 100 waarnemingen.
        get different() { return (10000 - this.counts.reduce((sum, n) => sum + n * n, 0)) / 10000; },
        get percent() { return formatter.format(this.different); },
        get marks() {
            const shapes = [
                '<circle r="6" fill="var(--widget-accent)"/>',
                '<rect x="-5.5" y="-5.5" width="11" height="11" fill="#08665d"/>',
                '<path d="M0 -7L7 6H-7Z" fill="#92620d"/>',
                '<path d="M0 -7L7 0L0 7L-7 0Z" fill="#763690"/>',
            ];
            let i = 0;
            return this.counts.map((n, group) => Array.from({ length: n }, () => {
                const x = 9 + 17 * (i % 20);
                const y = 9 + 17 * Math.floor(i++ / 20);
                return '<g transform="translate(' + x + ' ' + y + ')">' + shapes[group] + '</g>';
            }).join('')).join('');
        },
    };
}
