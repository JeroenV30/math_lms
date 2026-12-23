<x-widget title="De bron van een beving" component="seismicMap" :config="collect($params)->only(['a', 'b', 'c', 'factor'])->all()">
    <div x-show="!valid" class="text-sm text-danger" x-cloak>Controleer het meetnet en de omrekenfactor.</div>
    <template x-if="valid">
        <div>
            <div class="flex flex-wrap gap-3 text-sm">
                <label class="inline-flex items-center gap-2"><input type="checkbox" x-model="third">Station C tonen</label>
                <label class="inline-flex items-center gap-2"><input type="checkbox" x-model="bands">Foutmarges tonen</label>
            </div>
            <svg :view-box.camel="'0 0 372 356'" class="mx-auto w-full max-w-sm" font-size="16" font-weight="600" fill="#334155"
                 role="img" aria-label="Afstandscirkels rond de stations op de kaart. Het noorden ligt boven.">
                <path d="M344 48V19L337 29M344 19L351 29" stroke="#334155" stroke-width="2" fill="none"/>
                <text x="344" y="66" text-anchor="middle">N</text>
                <g x-html="map"></g>
            </svg>
            <div class="flex flex-wrap justify-around gap-2 rounded-lg bg-mist p-3 text-sm tabular-nums" aria-live="polite">
                <span>A <strong x-text="distance(0)"></strong></span>
                <span>B <strong x-text="distance(1)"></strong></span>
                <span x-show="third">C <strong x-text="distance(2)"></strong></span>
            </div>
            <div class="mt-3 text-sm" x-show="bands">
                <div>Marge bij A en B ±1 s</div>
                <label class="mt-2 block" x-show="third">Marge bij C ±<strong x-text="errorC"></strong> s
                    <input type="range" min="0" max="14" x-model.number="errorC" aria-label="Marge bij C in seconden" class="mt-2 block w-full">
                </label>
            </div>
        </div>
    </template>
</x-widget>
