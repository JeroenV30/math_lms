const percent = new Intl.NumberFormat('nl-NL', { style: 'percent', maximumFractionDigits: 1 });

export function thresholdTable({ scores, labels } = {}) {
    const values = String(scores).split(';');
    const actual = String(labels).split(';');
    if (values.length !== actual.length || !values.every(s => /^(100|[1-9]?\d)$/.test(s)) ||
        !actual.every(s => /^[01]$/.test(s))) return { valid: false };

    return {
        valid: true,
        threshold: 50,
        get rows() {
            return values.map((value, index) => {
                const expected = Number(actual[index]);
                const predicted = Number(Number(value) >= this.threshold);
                return { value, expected, predicted, correct: expected === predicted };
            });
        },
        get counts() {
            const counts = { tp: 0, fp: 0, fn: 0, tn: 0 };
            for (const row of this.rows) {
                if (row.predicted) row.correct ? counts.tp++ : counts.fp++;
                else row.correct ? counts.tn++ : counts.fn++;
            }
            return counts;
        },
        ratio(n, d) { return d ? percent.format(n / d) : 'Niet bepaald'; },
        get measures() {
            const { tp, fp, fn, tn } = this.counts;
            return [
                { name: 'Juist voorspeld', n: tp + tn, d: values.length },
                { name: 'Precisie', n: tp, d: tp + fp },
                { name: 'Recall', n: tp, d: tp + fn },
            ];
        },
    };
}
