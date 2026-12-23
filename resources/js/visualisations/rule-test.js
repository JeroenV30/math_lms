export function ruleTest() {
    return {
        numbers: ['', '', ''],
        prediction: '',
        attempts: [],
        revealed: false,
        get ready() {
            return this.numbers.every(n => n !== '' && n != null && Number.isInteger(Number(n)) &&
                Math.abs(Number(n)) <= 999) && ['yes', 'no'].includes(this.prediction);
        },
        check() {
            if (!this.ready || this.revealed) return;
            const [a, b, c] = this.numbers.map(Number);
            const fits = a < b && b < c;
            this.attempts.unshift({ triple: [a, b, c].join(' · '), expected: this.prediction === 'yes', fits });
            this.prediction = '';
        },
        reset() {
            this.numbers = ['', '', ''];
            this.prediction = '';
            this.attempts = [];
            this.revealed = false;
        },
    };
}
