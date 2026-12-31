<x-widget title="Verwachte genotypefrequenties" component="genotypeFrequency">
    <svg :view-box.camel="'0 0 372 264'" class="w-full" font-size="16" fill="#13241f" role="img"
         :aria-label="'Bij een allelfrequentie p van ' + fmt(p) + ' zijn de drie verwachte frequenties ' + frequencies.map(fmt).join(', ')">
        <path d="M56 26H336 M56 71H336 M56 116H336 M56 161H336 M56 206H336 M56 26V206 M126 26V206 M196 26V206 M266 26V206 M336 26V206" fill="none" stroke="#cbd5e1"/>
        <g text-anchor="end">
            <text x="45" y="32">100%</text><text x="45" y="77">75%</text>
            <text x="45" y="122">50%</text><text x="45" y="167">25%</text>
            <text x="45" y="212">0%</text>
        </g>
        <g text-anchor="middle">
            <text x="56" y="231">0%</text><text x="126" y="231">25%</text>
            <text x="196" y="231">50%</text><text x="266" y="231">75%</text>
            <text x="336" y="231">100%</text>
            <text x="196" y="256">Allelfrequentie p</text>
        </g>
        <g fill="none" stroke-width="2.8">
            <path d="M56 206Q196 206 336 26" stroke="var(--widget-accent)"/>
            <path d="M56 206Q196 26 336 206" stroke="#92620d" stroke-dasharray="9 3"/>
            <path d="M56 26Q196 206 336 206" stroke="#08665d" stroke-dasharray="3 3"/>
        </g>
        <path :d="'M' + x + ' 20V212'" stroke="#13241f" stroke-width="1.5"/>
        <g x-html="indicators"></g>
    </svg>
    <label class="mt-3 block text-sm">p = <strong x-text="fmt(p)"></strong> · q = <strong x-text="fmt(q)"></strong>
        <input type="range" min="0" max="100" step="1" x-model.number="percent" aria-label="Allelfrequentie p in procenten" class="mt-2 block w-full">
    </label>
    <dl class="mt-4 grid grid-cols-3 gap-2 rounded-lg bg-mist p-3 text-center text-sm tabular-nums" aria-live="polite">
        <div class="text-[color:var(--widget-accent)]"><dt>p²</dt><dd class="font-semibold" x-text="fmt(frequencies[0])"></dd></div>
        <div class="text-[#92620d]"><dt>2pq</dt><dd class="font-semibold" x-text="fmt(frequencies[1])"></dd></div>
        <div class="text-[#08665d]"><dt>q²</dt><dd class="font-semibold" x-text="fmt(frequencies[2])"></dd></div>
    </dl>
</x-widget>
