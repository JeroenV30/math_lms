const formatter = new Intl.NumberFormat('nl-NL', { maximumFractionDigits: 2 });

export function responseBounds({ total, returned, yes } = {}) {
    const counts = [total, returned, yes].map(v => /^\d+$/.test(String(v)) ? Number(v) : NaN);
    if (!counts.every(Number.isSafeInteger)) return { valid: false };

    const [n, answers, positive] = counts;
    if (answers < 1 || answers > n || positive > answers) return { valid: false };

    const missing = n - answers;
    const percent = (x, base = n) => formatter.format(100 * x / base) + '%';
    return {
        valid: true,
        n, answers, positive, missing,
        extra: 0,
        respondents: percent(positive, answers),
        lower: percent(positive),
        upper: percent(positive + missing),
        get estimate() { return percent(positive + this.extra); },
        get segments() {
            return [positive, this.extra, missing - this.extra, answers - positive]
                .map(count => 100 * count / n + '%');
        },
    };
}
