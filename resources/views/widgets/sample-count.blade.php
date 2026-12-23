<x-widget title="Kans op een telling" component="sampleCount" :config="collect($params)->only(['chance'])->all()">
    <div x-show="!valid" class="text-sm text-danger" x-cloak>Kies een kans van 0,25, 0,5 of 0,75.</div>
    <template x-if="valid">
        <div>
            <fieldset x-id="['sample']" class="flex flex-wrap gap-4 text-sm">
                <legend class="mb-1">Steekproefgrootte</legend>
                @foreach ([4, 16, 64] as $n)
                    <label class="inline-flex items-center gap-1">
                        <input type="radio" :name="$id('sample')" :checked="n === {{ $n }}" @change="setSize({{ $n }})" class="accent-accent">
                        {{ $n }}
                    </label>
                @endforeach
            </fieldset>
            <svg :view-box.camel="'0 0 372 237'" class="mt-4 w-full" font-size="16" fill="#334155" role="img"
                 :aria-label="'Verdeling van het aandeel met het kenmerk. De kans op precies ' + k + ' van de ' + n + ' is ' + percent(probability)">
                <text x="44" y="17">Kans op precies dit aantal</text>
                <path d="M44 28H356 M44 103H356 M44 178H356" stroke="#cbd5e1"/>
                <g text-anchor="end">
                    <text x="39" y="34">50%</text>
                    <text x="39" y="109">25%</text>
                    <text x="39" y="183">0%</text>
                </g>
                <g x-html="bars"></g>
                <circle :cx="selectedX" cy="178" r="4" fill="#a34415"/>
                <g text-anchor="middle">
                    <text x="56" y="200">0%</text><text x="128" y="200">25%</text>
                    <text x="200" y="200">50%</text><text x="272" y="200">75%</text>
                    <text x="344" y="200">100%</text>
                    <text x="200" y="229">Aandeel met het kenmerk</text>
                </g>
            </svg>
            <label class="mt-3 block text-sm">Aantal met het kenmerk <strong x-text="k"></strong> van <span x-text="n"></span>
                <input type="range" min="0" :max="n" x-model.number="k" aria-label="Aantal met het kenmerk" class="mt-2 block w-full">
            </label>
            <dl class="mt-4 grid grid-cols-2 gap-3 rounded-lg bg-mist p-3 text-sm tabular-nums" aria-live="polite">
                <div><dt>Aandeel</dt><dd class="font-semibold" x-text="percent(k / n)"></dd></div>
                <div><dt>Kans op dit aantal</dt><dd class="font-semibold" x-text="percent(probability)"></dd></div>
            </dl>
        </div>
    </template>
</x-widget>
