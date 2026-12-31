const normalize = text => text.normalize('NFD').replace(/\p{M}/gu, '').toLowerCase().trim();

export function setupReference(root) {
    if (!root) return;
    const bar = root.querySelector('[data-filter]');
    const search = bar.querySelector('input');
    const jump = bar.querySelector('[data-jump]');
    const subject = bar.querySelector('[data-subject]');
    const choices = root.querySelector('[data-choices]');
    const boxes = [...root.querySelectorAll('[data-choices] input')];
    const groups = [...root.querySelectorAll('[data-group]')].map((section, index) => {
        const heading = section.querySelector('h2');
        const option = new Option(heading.textContent.trim(), String(index));
        jump.add(option);
        return { section, heading, option };
    });
    const entries = [...root.querySelectorAll('[data-entry]')].map(element => ({
        element,
        text: normalize(element.textContent),
        domains: element.dataset.domains?.split(' '),
    }));
    if (!entries.length) return;
    bar.hidden = false;
    if (choices) choices.hidden = false;

    function filter(reposition = true) {
        const query = normalize(search.value);
        const selected = boxes.filter(box => box.checked).map(box => box.value);
        if (subject) {
            subject.value = selected.length === boxes.length ? '' : selected.length === 1 ? selected[0] : 'custom';
        }
        let count = 0;
        for (const { element, text, domains } of entries) {
            element.hidden = !text.includes(query) || !!domains && !domains.some(id => selected.includes(id));
            if (!element.hidden) count++;
        }
        for (const { section, option } of groups) {
            section.hidden = option.disabled = !section.querySelector('[data-entry]:not([hidden])');
        }
        bar.querySelector('[role=status]').textContent = count ? count + ' van ' + entries.length :
            boxes.length && !selected.length ? 'Je hebt alle domeinen verborgen.' : 'Geen resultaten. Pas je zoekterm aan.';
        if (reposition && root.getBoundingClientRect().top < 0) root.scrollIntoView();
    }

    jump?.addEventListener('change', () => {
        if (!jump.value) return;
        const { heading, section } = groups[jump.value];
        heading.tabIndex = -1;
        heading.focus({ preventScroll: true });
        section.scrollIntoView();
        jump.value = '';
    });
    subject?.addEventListener('change', () => {
        for (const box of boxes) box.checked = !subject.value || subject.value === box.value;
        filter();
    });
    choices?.addEventListener('change', () => filter(false));
    search.addEventListener('input', () => filter());
    filter(false);
}
