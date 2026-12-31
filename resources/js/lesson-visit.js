export function watchLesson(element) {
    if (!element) return;
    let remaining = Number(element.dataset.visitSeconds) * 1000;
    let timer, start;
    function update() {
        if (start !== undefined) {
            clearTimeout(timer);
            remaining -= performance.now() - start;
            start = undefined;
        }
        if (document.visibilityState !== 'visible') return;
        start = performance.now();
        timer = setTimeout(() => {
            if (document.hidden) return;
            document.removeEventListener('visibilitychange', update);
            fetch(element.dataset.visit, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                keepalive: true,
            }).catch(() => {});
        }, remaining);
    }
    document.addEventListener('visibilitychange', update);
    update();
}
