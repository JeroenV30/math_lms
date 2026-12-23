export function tapeSteps() {
    return {
        initial: 3,
        step: 0,
        get stopped() { return this.step > this.initial; },
        get position() { return Math.min(this.step, this.initial); },
        get count() { return this.initial + Number(this.stopped); },
        get marked() { return this.position < this.count; },
        next() { if (!this.stopped) this.step++; },
        previous() { if (this.step > 0) this.step--; },
    };
}
