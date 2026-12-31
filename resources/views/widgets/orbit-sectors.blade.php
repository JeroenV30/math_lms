<x-widget title="Gelijke tijden in een ellips" component="orbitSectors">
    <svg :view-box.camel="'0 0 360 330'" class="mx-auto w-full max-w-sm" role="img"
         :aria-label="'Twee perken van elk ' + percent + '% van het baanoppervlak. Draaihoek bij het perihelium ' + near.label + ' en bij het aphelium ' + far.label + '.'">
        <ellipse cx="180" cy="165" rx="151" :ry="b" fill="#f3f6fb" stroke="#516273" stroke-width="2"/>
        <g transform="translate(360 0) scale(-1 1)">
            <path :d="far.path" fill="#f6ddb5" stroke="#994013" stroke-width="2"/>
            <path :d="near.path" fill="#d2e3ff" stroke="var(--widget-accent)" stroke-width="2"/>
            <circle :cx="sun" cy="165" r="7" stroke="#7e4513" stroke-width="1.5" fill="#ffd158"/>
        </g>
        <text :x="360 - sun" y="146" font-size="16" fill="#55310e" stroke="white" stroke-width="4" paint-order="stroke" text-anchor="middle">Zon</text>
    </svg>
    <dl class="mb-4 grid grid-cols-2 gap-3 rounded-lg bg-mist p-3 text-sm tabular-nums" aria-live="polite">
        <div class="text-[color:var(--widget-accent)]"><dt>Perihelium</dt><dd class="font-semibold" x-text="near.label"></dd></div>
        <div class="text-right text-[#994013]"><dt>Aphelium</dt><dd class="font-semibold" x-text="far.label"></dd></div>
    </dl>
    <div class="grid gap-3 text-sm sm:grid-cols-2">
        <label>Excentriciteit <strong x-text="eccentricity"></strong>
            <input type="range" min="0" max="0.75" step="0.05" x-model.number="e" class="mt-2 block w-full" aria-label="Excentriciteit">
        </label>
        <label>Omlooptijd per perk <strong x-text="percent"></strong>%
            <input type="range" min="2" max="20" step="1" x-model.number="percent" class="mt-2 block w-full" aria-label="Percentage van de omlooptijd per perk">
        </label>
    </div>
</x-widget>
