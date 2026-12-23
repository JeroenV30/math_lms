export function causalRoutes() {
    return {
        circuit: true,
        manual: false,
        get cases() {
            return [true, false].map(signal => ({
                signal,
                light: this.circuit && (this.manual || signal),
            }));
        },
        get changes() {
            const [withSignal, withoutSignal] = this.cases;
            return withSignal.light !== withoutSignal.light;
        },
    };
}
