export function pulsePattern(group) {
    return Array.from({ length: 12 }, (_, i) => ({
        index: i,
        accent: i % group === 0,
        number: i % group + 1,
    }));
}

// Eén korte toon per puls. Alleen de amplitude verschilt bij de accenten.
export function schedulePulses(context, pattern, tempo) {
    const start = context.currentTime + 0.06;
    const interval = 60 / tempo;
    for (const { index, accent } of pattern) {
        const at = start + index * interval;
        const sound = context.createOscillator();
        const level = context.createGain();
        sound.frequency.value = 440;
        level.gain.setValueAtTime(0, at);
        level.gain.linearRampToValueAtTime(accent ? 0.13 : 0.04, at + 0.005);
        level.gain.exponentialRampToValueAtTime(0.0001, at + 0.14);
        sound.connect(level).connect(context.destination);
        sound.start(at);
        sound.stop(at + 0.15);
    }
    return { start, interval };
}

export function pulseGroups() {
    // Audioknooppunten buiten de reactieve Alpine-proxy houden.
    let active = null;
    let frame = null;
    return {
        group: 3,
        tempo: 120,
        running: false,
        current: -1,
        failed: false,
        get pattern() { return pulsePattern(this.group); },
        async play() {
            if (this.running) return;
            this.failed = false;
            this.running = true;
            let context;
            try {
                context = new (window.AudioContext || window.webkitAudioContext)();
                active = context;
                await context.resume();
                if (context !== active) return;
                const { start, interval } = schedulePulses(context, this.pattern, this.tempo);
                const tick = () => {
                    const index = Math.floor((context.currentTime - start) / interval);
                    if (index >= 12) return this.stop();
                    this.current = index;
                    frame = requestAnimationFrame(tick);
                };
                tick();
            } catch {
                if (context && context !== active) return;
                this.stop();
                this.failed = true;
            }
        },
        stop() {
            if (frame !== null) cancelAnimationFrame(frame);
            frame = null;
            active?.close().catch(() => {});
            active = null;
            this.running = false;
            this.current = -1;
        },
        destroy() { this.stop(); },
    };
}
