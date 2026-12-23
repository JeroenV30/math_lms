// Een oefenvoorbeeld wordt alleen als tekst gekopieerd, nooit uitgevoerd.
export function setupCodeExamples(root = document) {
    const sizes = new ResizeObserver(entries => {
        for (const { target } of entries) {
            target.nextElementSibling.hidden = target.scrollWidth <= target.clientWidth;
        }
    });
    for (const code of root.querySelectorAll('article pre > code.language-python, article pre > code.language-sql')) {
        const pre = code.parentElement;
        if (pre.closest('.code-example')) continue;
        const language = code.classList.contains('language-python') ? 'Python' : 'SQL';
        const block = document.createElement('div');
        block.className = 'code-example';
        const header = document.createElement('div');
        header.className = 'code-example-head';
        const button = document.createElement('button');
        button.type = 'button';
        button.textContent = 'Code kopiëren';
        const message = document.createElement('span');
        message.setAttribute('role', 'status');
        message.className = 'code-example-status';
        const hint = document.createElement('span');
        hint.className = 'code-example-hint';
        hint.textContent = 'Schuif opzij voor de hele regel.';
        hint.hidden = true;
        header.append(language, button);
        pre.before(block);
        pre.tabIndex = 0;
        pre.setAttribute('aria-label', language + '-voorbeeld');
        block.append(header, pre, hint, message);
        sizes.observe(pre);
        button.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(code.textContent);
                message.textContent = 'Code gekopieerd.';
            } catch {
                pre.focus();
                window.getSelection().selectAllChildren(code);
                message.textContent = 'Code geselecteerd. Kies Kopiëren om de tekst over te nemen.';
            }
        });
    }
}
