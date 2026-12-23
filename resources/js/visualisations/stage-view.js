// In bovenaanzicht staat het scherm halverwege tussen de kijker en punt A.
export function stageView() {
    return {
        seat: 165,
        screen: 165,
        get intersection() { return (this.seat + 165) / 2; },
        get blocked() { return Math.abs(this.intersection - this.screen) <= 30; },
        get result() {
            if (!this.blocked) return 'Je hebt vrij zicht op A.';
            if (Math.abs(this.intersection - this.screen) === 30) return 'Je zichtlijn raakt de rand van het scherm.';
            return 'Het scherm staat tussen jou en A.';
        },
    };
}
