// Eendimensionale botsing zonder uitwendige krachtstoot. De karretjes
// raken elkaar op t = 0. Op dat tijdstip tonen we de eindsnelheden.
const massA = 0.5;
const initialSpeed = 2;
const formatter = new Intl.NumberFormat('nl-NL', { maximumFractionDigits: 3 });

export function cartCollision() {
    return {
        massB: 0.5,
        time: 0.5,
        elastic: true,
        fmt: n => formatter.format(n),
        get after() {
            const common = massA * initialSpeed / (massA + this.massB);
            return this.elastic ? [2 * common - initialSpeed, 2 * common] : [common, common];
        },
        get speeds() {
            return this.time < 0 ? [initialSpeed, 0] : this.after;
        },
        get momentum() {
            const [a, b] = this.speeds;
            return massA * a + this.massB * b;
        },
        get kinetic() {
            const [a, b] = this.speeds;
            return (massA * a ** 2 + this.massB * b ** 2) / 2;
        },
        get positions() {
            // Linkerranden op de tekening, met 112 tekeneenheden per meter.
            return this.speeds.map((v, i) => 128 + i * 44 + 112 * v * this.time);
        },
    };
}
