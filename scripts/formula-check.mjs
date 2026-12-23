// Dezelfde afbakening als MarkdownRenderer::CODE_FENCE.
export function withoutCodeBlocks(text) {
    return text.replace(/^ {0,3}```[^`\r\n]*\r?\n[\s\S]*?^ {0,3}```[ \t]*\r?$/gm, '');
}

// Een verdwenen backslash levert vaak geldige losse variabelen op. Na het
// inlezen van JSON kan \text ook bestaan uit een tab gevolgd door 'ext'.
const escapedControl = /[\x00-\x08\x0b\x0c\x0e-\x1f]|\t(?:ext\{|imes)/;
const bareCommand = /(?<![a-zA-Z\\])(?:Delta|cdot|pm|times|approx|leq|geq|circ|theta|omega|alpha|beta|gamma|rightarrow|Rightarrow)(?![a-zA-Z])/;
const bareGroup = /(?<![a-zA-Z\\])(?:frac|sqrt|mathrm|bar|vec)\{/;

export function hasBrokenCommand(formula) {
    const math = formula.replace(/\\(?:text|mathrm|operatorname)\{[^{}]*\}/g, '');
    return escapedControl.test(formula) || bareCommand.test(math) || bareGroup.test(math);
}
