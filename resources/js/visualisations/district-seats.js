export function districtSeats() {
    return {
        shift: 0,
        get districts() {
            return [2, 2, 2, -3, -3].map((step, i) => {
                const a = 40 + step * this.shift;
                return { number: i + 1, a, b: 100 - a, winner: a > 50 ? 'A' : a < 50 ? 'B' : 'Gelijk' };
            });
        },
        get seats() {
            const a = this.districts.filter(d => d.winner === 'A').length;
            const b = this.districts.filter(d => d.winner === 'B').length;
            return { a, b, tied: 5 - a - b };
        },
        get proportional() {
            // In deze verdelingen is het aantal volle quota voor beide partijen geheel.
            const a = this.districts.reduce((sum, d) => sum + d.a, 0) / 100;
            return { a, b: 5 - a };
        },
    };
}
