// De vaknamen en de teksttijdlijn zijn de toetsenbordroute. Op een aanraakscherm
// kiest één tik een kerf en opent de link in het bijschrift de gebeurtenis.
export function setupMap(map) {
    if (!map) return;
    const tip = map.querySelector('.map-tip');
    let active;
    const clear = () => {
        active?.classList.remove('selected');
        active = null;
        tip.hidden = true;
    };
    for (const lane of map.querySelectorAll('.map-lane')) {
        const marks = [...lane.children];
        if (!marks.length) continue;
        const show = event => {
            const rect = lane.getBoundingClientRect();
            const x = (event.clientX - rect.left) / rect.width * 100;
            const distance = mark => Math.abs(parseFloat(mark.style.left) - x);
            const mark = marks.reduce((a, b) => distance(a) <= distance(b) ? a : b);
            if (mark === active) return;
            clear();
            active = mark;
            mark.classList.add('selected');
            tip.href = lane.dataset.timeline + '#' + encodeURIComponent(mark.dataset.id);
            tip.textContent = mark.dataset.label;
            tip.hidden = false;
            const center = lane.offsetLeft + mark.offsetLeft;
            tip.style.left = Math.max(0, Math.min(center - tip.offsetWidth / 2, map.clientWidth - tip.offsetWidth)) + 'px';
            tip.style.top = (lane.offsetTop - tip.offsetHeight) + 'px';
        };
        lane.addEventListener('pointermove', e => { if (e.pointerType === 'mouse') show(e); });
        lane.addEventListener('click', e => {
            show(e);
            if (e.pointerType === 'mouse') location.assign(tip.href);
        });
    }
    map.addEventListener('pointerleave', e => { if (e.pointerType === 'mouse') clear(); });
    document.addEventListener('click', e => { if (!e.target.closest('.map-lane, .map-tip')) clear(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') clear(); });
    window.addEventListener('resize', clear);
}
