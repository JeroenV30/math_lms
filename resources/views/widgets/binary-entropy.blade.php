<x-widget title="Onzekerheid bij twee uitkomsten" component="binaryEntropy">
    <div class="mx-auto max-w-md text-sm tabular-nums">
        <label class="block">
            <span class="flex flex-wrap justify-between gap-1">
                <strong x-text="'Kans op A · ' + percent + '%'"></strong>
                <span x-text="'Kans op B · ' + (100 - percent) + '%'"></span>
            </span>
            <input type="range" min="0" max="100" step="1" x-model.number="percent" class="mt-2 block w-full" aria-label="Kans op A in procenten">
        </label>
        <svg viewBox="0 0 300 202" class="my-2 w-full" aria-hidden="true" fill="#13241f" font-size="12">
            <text x="36" y="13">Entropie (bit)</text>
            <path d="M36 28H276 M36 93H276 M156 28V158" fill="none" stroke="#bcc6d4" stroke-dasharray="3 3"/>
            <path d="M36 24V158H281" fill="none" stroke="currentColor"/>
            <g text-anchor="end">
                <text x="29" y="32">1</text>
                <text x="29" y="97">0,5</text>
                <text x="29" y="162">0</text>
            </g>
            <g text-anchor="middle">
                <text x="36" y="175">0%</text>
                <text x="156" y="175">50%</text>
                <text x="276" y="175">100%</text>
                <text x="156" y="196">Kans op A</text>
            </g>
            <polyline :points="curve" fill="none" stroke="var(--widget-accent)" stroke-width="2.5"/>
            <line :x1="36 + 2.4 * percent" :x2="36 + 2.4 * percent" :y1="158 - 130 * average" y2="158" stroke="#92620d" stroke-dasharray="4 2"/>
            <circle :cx="36 + 2.4 * percent" :cy="158 - 130 * average" r="5" fill="#92620d"/>
        </svg>
        <div class="rounded-lg bg-mist p-3 text-center" aria-live="polite">
            Gemiddelde hoeveelheid informatie
            <strong class="block" x-text="fmt(average) + ' bit per bericht'"></strong>
        </div>
    </div>
</x-widget>
