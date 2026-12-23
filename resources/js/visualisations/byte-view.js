export function byteView() {
    return {
        value: 65,
        groups: [[128, 64, 32, 16], [8, 4, 2, 1]],
        bit(weight) { return (this.value & weight) ? 1 : 0; },
        toggle(weight) { this.value ^= weight; },
        get binary() { return this.value.toString(2).padStart(8, '0'); },
        get hex() { return this.value.toString(16).padStart(2, '0').toUpperCase(); },
        get terms() { return this.groups.flat().filter(weight => this.bit(weight)).join(' + ') || '0'; },
        get ascii() {
            if (this.value > 127) return 'Buiten ASCII';
            if (this.value < 32 || this.value === 127) return 'Stuurteken';
            if (this.value === 32) return 'Spatie';
            return String.fromCharCode(this.value);
        },
    };
}
