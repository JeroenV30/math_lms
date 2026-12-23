// Vergelijk de twee korte versies woord voor woord. Interpunctie telt apart.
const tokens = s => s.match(/[\p{L}\p{M}\p{N}]+(?:['’\-][\p{L}\p{M}\p{N}]+)*|[^\s]/gu) ?? [];
const limit = 400;

// Zoek een langste gemeenschappelijke deelrij. Bewaar de originele spaties en
// regeleinden bij het markeren, ook als een woord meer dan eens voorkomt.
export function compareDrafts(original, revision) {
    if (original.length > limit || revision.length > limit) return null;
    const a = tokens(original), b = tokens(revision);
    const lengths = Array.from({ length: a.length + 1 }, () => new Uint16Array(b.length + 1));
    for (let i = a.length - 1; i >= 0; i--) {
        for (let j = b.length - 1; j >= 0; j--) {
            lengths[i][j] = a[i] === b[j]
                ? 1 + lengths[i + 1][j + 1]
                : Math.max(lengths[i + 1][j], lengths[i][j + 1]);
        }
    }

    const left = new Set(), right = new Set();
    let i = 0, j = 0;
    while (i < a.length && j < b.length) {
        if (a[i] === b[j]) {
            left.add(i++);
            right.add(j++);
        } else if (lengths[i + 1][j] >= lengths[i][j + 1]) {
            i++;
        } else {
            j++;
        }
    }

    function mark(source, parts, kept) {
        const spans = [];
        let end = 0;
        parts.forEach((token, index) => {
            const start = source.indexOf(token, end);
            const changed = !kept.has(index);
            if (spans.at(-1)?.changed === changed) {
                spans.at(-1).text += source.slice(end, start) + token;
            } else {
                if (start > end) spans.push({ text: source.slice(end, start), changed: false });
                spans.push({ text: token, changed });
            }
            end = start + token.length;
        });
        if (source.length > end) spans.push({ text: source.slice(end), changed: false });
        return spans;
    }
    return { before: mark(original, a, left), after: mark(revision, b, right) };
}

export function revision({ text } = {}) {
    if (typeof text !== 'string' || !text.trim() || text.length > limit) return { valid: false };
    return {
        valid: true,
        draft: text,
        limit,
        get changes() { return compareDrafts(text, this.draft); },
    };
}
