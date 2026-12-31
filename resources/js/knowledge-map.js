// De kaart van kennis. Alle posities zijn percentages van de hele tijdas; inzoomen
// verandert alleen --from en --scale, waarna de CSS alles verplaatst.
const REACH = 9;

/** Index van de positie die het dichtst bij x ligt, binnen het zichtbare deel; -1 als dat leeg is. */
export function nearest(positions, x, from = 0, until = Infinity) {
    let best = -1;
    positions.forEach((position, i) => {
        if (position < from || position >= until) return;
        if (best < 0 || Math.abs(position - x) < Math.abs(positions[best] - x)) best = i;
    });
    return best;
}

/** De kerven staan op tijdsvolgorde. De eindgrens hoort bij de volgende periode. */
export function visibleRange(positions, from, until) {
    const first = positions.findIndex(x => x >= from && x < until);
    if (first < 0) return null;
    return { first, last: positions.findLastIndex(x => x < until) };
}

export function setupMap(map) {
    if (!map) return;
    const board = map.closest('.map-board');
    const { periods, subjects, people } = JSON.parse(board.querySelector('[data-map-data]').textContent);
    const controls = board.querySelector('[data-map-controls]');
    const panel = board.querySelector('[data-map-panel]');
    const plot = map.querySelector('.map-plot');
    const tip = map.querySelector('.map-tip');
    const threads = [...map.querySelectorAll('.map-thread')];
    const threadPositions = threads.map(thread => people[thread.dataset.person].x);
    const lanes = [...map.querySelectorAll('.map-row')].map(row => {
        const id = row.dataset.subject;
        const el = row.querySelector('.map-lane');
        const events = subjects[id].events;
        return { id, row, el, events, marks: [...el.children], positions: events.map(event => event.x), index: 0 };
    });
    let period = null;
    let chosen = null;
    let hovered = null;

    const range = () => period === null ? [0, Infinity] : [periods[period].x, periods[period].x + periods[period].width];

    const text = (selector, value) => { panel.querySelector(selector).textContent = value; };
    const link = (label, href) => Object.assign(document.createElement('a'), { textContent: label, href });

    function clearHover() {
        hovered?.classList.remove('hovered');
        hovered = null;
        tip.hidden = true;
    }

    function clearChoice() {
        chosen = null;
        map.classList.remove('following');
        for (const el of map.querySelectorAll('.selected, .followed')) el.classList.remove('selected', 'followed');
        controls.elements.denker.value = '';
        panel.hidden = true;
    }

    function setPeriod(value) {
        period = value;
        clearHover();
        const { x, width } = period === null ? { x: 0, width: 100 } : periods[period];
        map.style.setProperty('--from', x);
        map.style.setProperty('--scale', 100 / width);
        map.classList.toggle('zoomed', period !== null);
        for (const tick of map.querySelectorAll('.map-tick')) tick.hidden = Number(tick.dataset.period) !== period;
        controls.elements.periode.value = period ?? '';
        for (const lane of lanes) {
            const { el } = lane;
            lane.visible = visibleRange(lane.positions, ...range());
            if (!lane.visible) {
                el.removeAttribute('role');
                el.removeAttribute('tabindex');
                el.setAttribute('aria-hidden', 'true');
                continue;
            }
            el.removeAttribute('aria-hidden');
            el.tabIndex = 0;
            el.setAttribute('role', 'slider');
            el.setAttribute('aria-label', `Kerven van ${subjects[lane.id].name}`);
            el.setAttribute('aria-valuemin', 1);
            const { first, last } = lane.visible;
            el.setAttribute('aria-valuemax', last - first + 1);
            setIndex(lane, lane.index >= first && lane.index <= last ? lane.index : first);
        }
    }

    function setIndex(lane, index) {
        lane.index = index;
        const { year, title } = lane.events[index];
        lane.el.setAttribute('aria-valuenow', index - lane.visible.first + 1);
        lane.el.setAttribute('aria-valuetext', `${year}: ${title}`);
    }

    function openPanel(live) {
        panel.setAttribute('aria-live', live ? 'polite' : 'off');
        panel.hidden = false;
    }

    // Het paneel plakt onderaan het scherm. Schuif de gekozen rijen erboven, als ze samen passen.
    function uncover(rows) {
        const hidden = rows.at(-1).getBoundingClientRect().bottom - panel.getBoundingClientRect().top;
        const room = rows[0].getBoundingClientRect().top;
        if (hidden > 0) window.scrollBy(0, Math.min(hidden, Math.max(0, room)));
    }

    function selectEvent(lane, index, live = false) {
        clearHover();
        clearChoice();
        const event = lane.events[index];
        chosen = { lane, index };
        setIndex(lane, index);
        lane.marks[index].classList.add('selected');
        openPanel(live);
        text('h2', `${event.year}: ${event.title}`);
        const body = panel.querySelector('[data-body]');
        // Een enkele samenvatting bevat een formule tussen dollartekens.
        body.replaceChildren(...event.summary.split('$').map((part, i) => {
            const span = document.createElement('span');
            span.textContent = part;
            if (i % 2) span.className = 'math';
            return span;
        }));
        window.renderMath(body);
        const links = [link(`Lees verder op de tijdlijn van ${subjects[lane.id].name}`,
            `${subjects[lane.id].timeline}#${encodeURIComponent(event.id)}`)];
        for (const id of event.people.filter(id => people[id])) {
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = `Volg ${people[id].name}`;
            button.addEventListener('click', () => {
                selectPerson(id);
                controls.elements.denker.focus();
            });
            links.push(button);
        }
        panel.querySelector('[data-links]').replaceChildren(...links);
        const { first, last } = lane.visible;
        text('[data-count]', `Kerf ${index - first + 1} van ${last - first + 1}`);
        for (const button of panel.querySelectorAll('[data-step]')) {
            button.hidden = false;
            const next = index + Number(button.dataset.step);
            button.disabled = next < first || next > last;
        }
        uncover([lane.row]);
    }

    function selectPerson(id) {
        clearHover();
        clearChoice();
        const person = people[id];
        chosen = { person: id };
        const [from, until] = range();
        if (person.x < from || person.x >= until) setPeriod(null);
        map.classList.add('following');
        threads.find(thread => thread.dataset.person === id).classList.add('followed');
        for (const lane of lanes) {
            lane.row.classList.toggle('followed', person.subjects.includes(lane.id));
            lane.events.forEach((event, i) => lane.marks[i].classList.toggle('followed', event.people.includes(id)));
        }
        controls.elements.denker.value = id;
        openPanel(true);
        text('h2', person.lived ? `${person.name} (${person.lived})` : person.name);
        text('[data-body]', person.known_for);
        panel.querySelector('[data-links]').replaceChildren('Lees meer bij:',
            ...person.subjects.map(subject => link(subjects[subject].name, `${subjects[subject].people}/${encodeURIComponent(id)}`)));
        text('[data-count]', '');
        for (const button of panel.querySelectorAll('[data-step]')) button.hidden = true;
        uncover(lanes.filter(lane => person.subjects.includes(lane.id)).map(lane => lane.row));
    }

    /** Op een kerf wijst de aanwijzer die kerf aan; in de ruimte ertussen een draad die daar vlakbij loopt. */
    function hit(lane, pointer) {
        const box = lane.el.getBoundingClientRect();
        const [from, until] = range();
        const width = period === null ? 100 : periods[period].width;
        const x = from + (pointer.clientX - box.left) / box.width * width;
        const height = (pointer.clientY - box.top) / box.height;
        if (height < .2 || height > .8) {
            const candidates = threadPositions.map((position, i) => {
                const line = threads[i].firstElementChild.getBoundingClientRect();
                const end = threads[i].querySelector('i:last-of-type').getBoundingClientRect();
                return pointer.clientY >= line.top && pointer.clientY <= end.bottom ? position : -1;
            });
            const i = nearest(candidates, x, from, until);
            if (i >= 0 && Math.abs(candidates[i] - x) / width * box.width <= REACH) return { person: threads[i].dataset.person, el: threads[i] };
        }
        const index = nearest(lane.positions, x, from, until);
        return index < 0 ? null : { lane, index, el: lane.marks[index] };
    }

    function hover(target) {
        if (target?.el === hovered) return;
        clearHover();
        if (!target) return;
        hovered = target.el;
        hovered.classList.add('hovered');
        const event = target.lane?.events[target.index];
        tip.textContent = event ? `${event.year}: ${event.title}` : people[target.person].name;
        tip.hidden = false;
        const area = map.getBoundingClientRect();
        const mark = hovered.getBoundingClientRect();
        const top = event ? target.lane.el.getBoundingClientRect().top : hovered.firstElementChild.getBoundingClientRect().top - 8;
        tip.style.left = Math.max(0, Math.min(mark.left - area.left - tip.offsetWidth / 2, map.clientWidth - tip.offsetWidth)) + 'px';
        tip.style.top = top - area.top - tip.offsetHeight + 'px';
    }

    for (const lane of lanes) {
        const { el } = lane;
        el.addEventListener('pointermove', e => { if (e.pointerType === 'mouse') hover(hit(lane, e)); });
        el.addEventListener('pointerleave', clearHover);
        el.addEventListener('click', e => {
            const target = hit(lane, e);
            if (target?.person) selectPerson(target.person);
            else if (target) selectEvent(lane, target.index, true);
        });
        el.addEventListener('keydown', e => {
            if (!lane.visible) return;
            const { first, last } = lane.visible;
            const current = chosen?.lane === lane ? lane.index : null;
            const move = { ArrowRight: 1, ArrowUp: 1, ArrowLeft: -1, ArrowDown: -1, PageUp: 10, PageDown: -10 }[e.key];
            let index;
            if (e.key === 'Home') index = first;
            else if (e.key === 'End') index = last;
            else if (e.key === 'Enter' || e.key === ' ') index = lane.index;
            // De eerste pijltjestoets opent de kerf waar de rij op staat.
            else if (move) index = current === null ? lane.index : Math.max(first, Math.min(last, current + move));
            else return;
            e.preventDefault();
            selectEvent(lane, index);
        });
    }

    plot.addEventListener('click', e => {
        const head = e.target.closest('.map-period');
        if (!head) return;
        const value = Number(head.dataset.period);
        clearChoice();
        setPeriod(value === period ? null : value);
    });
    controls.addEventListener('submit', e => e.preventDefault());
    controls.elements.periode.addEventListener('change', e => {
        clearChoice();
        setPeriod(e.target.value === '' ? null : Number(e.target.value));
    });
    controls.elements.denker.addEventListener('change', e => e.target.value ? selectPerson(e.target.value) : clearChoice());
    panel.addEventListener('click', e => {
        const step = Number(e.target.closest('[data-step]')?.dataset.step);
        if (step) selectEvent(chosen.lane, chosen.index + step, true);
        if (e.target.closest('[data-close]')) close();
    });
    function close() {
        const back = chosen?.lane?.el ?? controls.elements.denker;
        const inside = panel.contains(document.activeElement);
        clearHover();
        clearChoice();
        if (inside) back.focus({ preventScroll: true });
    }
    document.addEventListener('keydown', e => { if (e.key === 'Escape') close(); });
    window.addEventListener('resize', clearHover);
    setPeriod(null);
    controls.hidden = false;
    map.classList.add('ready');
}
