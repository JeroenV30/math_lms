<x-widget title="Een tik van een lichtklok" component="lightClock">
    <svg :view-box.camel="'0 0 374 196'" class="w-full" font-size="16" fill="#13241f"
         role="img" :aria-label="'Lichtpuls tussen twee spiegels. De klok beweegt in het lab met ' + fmt(beta) + ' maal de lichtsnelheid.'">
        <text x="12" y="21" font-weight="600">Met de klok mee</text>
        <text x="12" y="114" font-weight="600">Vanuit het lab</text>
        <path d="M12 95H362" stroke="#cbd5e1"/>
        <g fill="none" stroke="var(--widget-accent)" stroke-width="2.5" stroke-dasharray="5 3">
            <path d="M40 80V32"/>
            <path :d="path"/>
        </g>
        <g stroke="#13241f" stroke-width="4" stroke-linecap="round">
            <path d="M20 32H60 M20 80H60"/>
            <path :transform="'translate(' + labX + ' 0)'" d="M-20 128H20 M-20 176H20"/>
        </g>
        <g fill="#92620d" stroke="white" stroke-width="1.5">
            <circle cx="40" :cy="80 - height" r="6"/>
            <circle :cx="labX" :cy="176 - height" r="6"/>
        </g>
        <text x="88" y="62" x-text="fmt(elapsed) + ' ns'"></text>
        <text x="356" y="114" text-anchor="end" x-text="fmt(labElapsed) + ' ns'"></text>
    </svg>
    <div class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
        <label>Snelheid <strong x-text="fmt(beta)"></strong> c
            <input type="range" min="0" max="0.95" step="0.05" x-model.number="beta" aria-label="Snelheid als deel van de lichtsnelheid" class="mt-2 block w-full">
        </label>
        <label>Deel van de tik <strong x-text="fmt(100 * phase)"></strong>%
            <input type="range" min="0" max="1" step="0.05" x-model.number="phase" aria-label="Deel van de tik" class="mt-2 block w-full">
        </label>
    </div>
    <dl class="mt-4 grid grid-cols-2 gap-3 rounded-lg bg-mist p-3 text-sm tabular-nums sm:grid-cols-3" aria-live="polite">
        <div><dt>Klokstelsel</dt><dd class="font-semibold"><span x-text="fmt(elapsed)"></span> ns</dd></div>
        <div><dt>Labtijd</dt><dd class="font-semibold"><span x-text="fmt(labElapsed)"></span> ns</dd></div>
        <div><dt>Lorentzfactor</dt><dd class="font-semibold" x-text="fmt(gamma)"></dd></div>
    </dl>
</x-widget>
