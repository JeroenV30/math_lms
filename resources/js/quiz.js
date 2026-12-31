export const draftKey = (course, module, revision) => ['toets', course, module, revision].join(':');

export function saveDraft(storage, key, answers) {
    try {
        storage.setItem(key, JSON.stringify(answers));
        return true;
    } catch { return false; }
}

export function loadDraft(storage, key) {
    try {
        const data = JSON.parse(storage.getItem(key));
        return data && typeof data === 'object' && !Array.isArray(data) &&
            Object.values(data).every(v => Array.isArray(v) && v.every(x => typeof x === 'string')) ? data : null;
    } catch { return null; }
}

export function clearDraft(storage, key) {
    try { storage.removeItem(key); } catch { /* Opslag kan geblokkeerd zijn. */ }
}

function storage() {
    try { return window.localStorage; } catch { return null; }
}

export function clearSubmitted() {
    const key = document.querySelector('[data-submitted]')?.dataset.submitted;
    if (key) clearDraft(storage(), key);
}

export function quizOrder(items) {
    return {
        answer: [...items], isCorrect: false, status: null, start() {},
        restore(saved) {
            this.answer = saved?.length === items.length && items.every(i => saved.includes(i)) ? saved : [...items];
        },
        move(i, step) {
            const j = i + step;
            if (j < 0 || j >= items.length) return;
            [this.answer[i], this.answer[j]] = [this.answer[j], this.answer[i]];
            this.$nextTick(() => this.$dispatch('input'));
        },
    };
}

export function quiz(course, module, revision) {
    const key = draftKey(course, module, revision);
    let timer, form, sections;
    const store = storage();
    return {
        answered: 0, missing: [], submitting: false, restored: false, unavailable: !store,
        init() {
            form = this.$el;
            sections = [...form.querySelectorAll('.exercise')];
            this.$nextTick(() => {
                const data = loadDraft(store, key);
                if (data) this.restore(data);
                else this.count();
            });
            window.addEventListener('pagehide', () => this.flush());
            window.addEventListener('pageshow', () => { this.submitting = false; });
            window.addEventListener('storage', event => {
                if (event.key === key && !this.submitting && (!timer || event.newValue === null)) {
                    clearTimeout(timer);
                    timer = null;
                    this.restore(loadDraft(store, key));
                }
            });
        },
        restore(data) {
            this.restored = !!data;
            for (const section of sections) {
                const order = section.querySelector('[data-order]');
                if (order) {
                    order.dispatchEvent(new CustomEvent('restore-order', { detail: data?.[order.dataset.order] }));
                }
                for (const field of section.querySelectorAll('input:not([type=hidden])')) {
                    const value = data?.[field.name]?.[0] ?? '';
                    if (field.type === 'radio') field.checked = value === field.value;
                    else field.value = value;
                }
            }
            this.$nextTick(() => this.count());
        },
        count() {
            const data = new FormData(form);
            this.missing = [];
            sections.forEach((section, index) => {
                const order = section.querySelector('[data-order]');
                const answered = order
                    ? JSON.stringify(data.getAll(order.dataset.order)) !== order.dataset.initial
                    : [...section.querySelectorAll('input')].some(i => i.type === 'radio' ? i.checked : i.value.trim());
                if (!answered) this.missing.push(index + 1);
            });
            this.answered = sections.length - this.missing.length;
        },
        changed() {
            this.count();
            clearTimeout(timer);
            timer = setTimeout(() => this.flush(), 300);
        },
        flush() {
            if (!timer) return;
            clearTimeout(timer);
            timer = null;
            const data = new FormData(form);
            const answers = {};
            for (const name of data.keys()) {
                if (name.startsWith('answers[')) answers[name] = data.getAll(name);
            }
            this.unavailable = !saveDraft(store, key, answers);
        },
        resetAnswers() {
            clearTimeout(timer);
            timer = null;
            clearDraft(store, key);
            this.restore(null);
        },
        review() {
            this.$refs.warning.close();
            sections[this.missing[0] - 1]?.querySelector('input:not([type=hidden]), button:not(:disabled)')?.focus();
        },
        submitQuiz(confirmed = false) {
            if (this.submitting) return;
            this.count();
            this.flush();
            if (this.missing.length && !confirmed) return this.$refs.warning.showModal();
            this.submitting = true;
            form.submit();
        },
    };
}
