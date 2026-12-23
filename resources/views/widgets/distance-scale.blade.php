<x-widget title="De meetlat van het heelal" component="distanceScale" :config="collect($params)->only(['d', 'v'])->all()">
    <div x-show="!valid" class="text-sm text-danger" x-cloak>Controleer de afstands- en snelheidsreeks.</div>
    <template x-if="valid">
        <div>
            <div class="text-sm font-medium">Radiale snelheid (km/s)</div>
            <svg :view-box.camel="'0 0 350 297'" class="w-full" font-size="16" fill="#334155" role="img"
                 :aria-label="count + ' waarnemingen. De helling is ' + Math.round(slope) + ' km/s per Mpc.'">
                <path d="M56 22H328 M56 67H328 M56 112H328 M56 157H328 M56 247H328 M124 22V247 M192 22V247 M260 22V247 M328 22V247" stroke="#cbd5e1"/>
                <path d="M56 22V247 M56 202H328" stroke="#475569" stroke-width="1.5"/>
                <g text-anchor="end">
                    <text x="46" y="27">1200</text>
                    <text x="46" y="72">900</text>
                    <text x="46" y="117">600</text>
                    <text x="46" y="162">300</text>
                    <text x="46" y="207">0</text>
                    <text x="46" y="252">−300</text>
                </g>
                <g text-anchor="middle">
                    <text x="56" y="267">0</text>
                    <text x="124" y="267">1</text>
                    <text x="192" y="267">2</text>
                    <text x="260" y="267">3</text>
                    <text x="328" y="267">4</text>
                    <text x="192" y="291">Afstand (Mpc)</text>
                </g>
                <path :d="line" stroke="#12685c" stroke-width="2.5"/>
                <g x-html="dots" fill="#264ba6" stroke="white" stroke-width="0.6"></g>
                <circle :cx="selectedX" :cy="selectedY" r="7" stroke="#a94512" fill="none" stroke-width="2.5"/>
            </svg>
            <div class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                <label>Afstanden × <strong x-text="fmt(factor)"></strong>
                    <input type="range" min="1" max="2" step="0.1" x-model.number="factor" aria-label="Factor voor alle afstanden" class="mt-2 block w-full">
                </label>
                <label>Meetpunt <strong x-text="index"></strong> van <span x-text="count"></span>
                    <input type="range" min="1" :max="count" x-model.number="index" aria-label="Nummer van het meetpunt" class="mt-2 block w-full">
                </label>
            </div>
            <dl class="mt-4 grid grid-cols-2 gap-3 rounded-lg bg-mist p-3 text-sm tabular-nums sm:grid-cols-3" aria-live="polite">
                <div><dt>Afstand</dt><dd class="font-semibold" x-text="fmt(distance) + ' Mpc'"></dd></div>
                <div><dt>Snelheid</dt><dd class="font-semibold" x-text="fmt(speed) + ' km/s'"></dd></div>
                <div class="col-span-2 sm:col-span-1"><dt>Helling</dt><dd class="font-semibold" x-text="Math.round(slope) + ' km/s per Mpc'"></dd></div>
            </dl>
        </div>
    </template>
</x-widget>
