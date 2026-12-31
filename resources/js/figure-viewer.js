// Laat de oorspronkelijke afbeelding en het bijschrift ook zonder JavaScript leesbaar.
export function setupFigureViewer(root = document) {
    if (!window.HTMLDialogElement?.prototype.showModal) return;

    for (const image of root.querySelectorAll('figure.figure > img')) {
        if (image.closest('button, a, label')) continue;
        const open = document.createElement('button');
        open.type = 'button';
        open.className = 'figure-open';
        open.setAttribute('aria-haspopup', 'dialog');
        const label = document.createElement('span');
        label.textContent = 'Vergroten';
        image.before(open);
        if (image.getAttribute('src').endsWith('.svg')) {
            const scroll = document.createElement('span');
            scroll.className = 'figure-scroll';
            scroll.append(image);
            open.addEventListener('keydown', event => {
                if (!['ArrowLeft', 'ArrowRight'].includes(event.key) || scroll.scrollWidth <= scroll.clientWidth) return;
                event.preventDefault();
                scroll.scrollBy(event.key === 'ArrowRight' ? 100 : -100, 0);
            });
            open.append(scroll);
            label.className = 'figure-action';
        } else {
            open.append(image);
        }
        open.append(label);
        open.addEventListener('click', () => showFigure(image));
    }
}

function showFigure(image) {
    const dialog = document.createElement('dialog');
    dialog.className = 'figure-viewer';
    dialog.setAttribute('aria-label', 'Vergrote afbeelding');
    dialog.innerHTML = `
        <header>
            <button type="button" class="btn btn-secondary" aria-pressed="false">Zoom 2×</button>
            <button type="button" class="btn btn-primary" autofocus>Sluiten</button>
        </header>
        <div class="figure-viewport" tabindex="0" role="region" aria-label="Afbeelding"></div>`;
    const [zoom, close] = dialog.querySelectorAll('button');
    const viewport = dialog.querySelector('.figure-viewport');
    const copy = image.cloneNode();
    copy.loading = 'eager';
    const setAspect = () => copy.style.setProperty('--aspect', copy.naturalWidth / copy.naturalHeight);
    copy.addEventListener('load', setAspect, { once: true });
    viewport.append(copy);
    const caption = image.closest('figure').querySelector('figcaption');
    if (caption) {
        const credit = document.createElement('p');
        credit.textContent = caption.textContent;
        dialog.append(credit);
    }

    zoom.addEventListener('click', () => {
        const enlarged = viewport.classList.toggle('is-zoomed');
        zoom.setAttribute('aria-pressed', String(enlarged));
        viewport.scrollLeft = (viewport.scrollWidth - viewport.clientWidth) / 2;
        viewport.scrollTop = (viewport.scrollHeight - viewport.clientHeight) / 2;
        viewport.focus();
    });
    close.addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', event => {
        if (event.target === dialog) dialog.close();
    });
    dialog.addEventListener('close', () => dialog.remove(), { once: true });
    document.body.append(dialog);
    dialog.showModal();
}
