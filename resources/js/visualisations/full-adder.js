export function fullAdder() {
    return {
        inputs: [1, 1, 0],
        toggle(i) { this.inputs[i] ^= 1; },
        get sum() {
            const [a, b, carry] = this.inputs;
            return a ^ b ^ carry;
        },
        get carryOut() {
            const [a, b, carry] = this.inputs;
            return (a & b) | ((a ^ b) & carry);
        },
        get equation() {
            return this.inputs.join(' + ') + ' = ' + (2 * this.carryOut + this.sum);
        },
    };
}
