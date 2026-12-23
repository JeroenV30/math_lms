export function scheduleClick(context, at, peak) {
    const sound = context.createOscillator();
    const level = context.createGain();
    sound.frequency.value = 440;
    level.gain.setValueAtTime(0, at);
    level.gain.linearRampToValueAtTime(peak, at + 0.005);
    level.gain.exponentialRampToValueAtTime(0.0001, at + 0.14);
    sound.connect(level).connect(context.destination);
    sound.start(at);
    sound.stop(at + 0.15);
}

export function audioPlayer(schedule) {
    // Audioknooppunten buiten de reactieve Alpine-proxy houden.
    let active = null;
    let frame = null;
    return {
        running: false,
        current: -1,
        failed: false,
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
                const { start, interval, length } = schedule.call(this, context);
                const tick = () => {
                    const index = Math.floor((context.currentTime - start) / interval);
                    if (index >= length) return this.stop();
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
