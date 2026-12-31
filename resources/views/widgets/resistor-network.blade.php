<x-widget title="Twee weerstanden" component="resistorNetwork">
    <fieldset class="flex flex-wrap justify-center gap-4 text-sm">
        <legend class="sr-only">Schakeling</legend>
        <label><input type="radio" value="false" x-model.boolean="parallel"> In serie</label>
        <label><input type="radio" value="true" x-model.boolean="parallel"> Parallel</label>
    </fieldset>
    <svg :view-box.camel="'0 0 360 176'" class="mx-auto my-2 w-full max-w-md" font-size="16" fill="#13241f"
         role="img" :aria-label="fmt(voltage) + ' volt met ' + fmt(r1) + ' en ' + fmt(r2) + ' ohm ' + (parallel ? 'parallel' : 'in serie')">
        <g fill="none" stroke="#13241f" stroke-width="2.5">
            <path d="M66 81V24H163 M66 95V152H163 M48 81H84 M56 95H76"/>
            <g x-show="!parallel">
                <path d="M163 24H284V38 M284 78V98 M284 138V152H163"/>
                <rect x="273" y="38" width="22" height="40" stroke="var(--widget-accent)"/>
                <rect x="273" y="98" width="22" height="40" stroke="#92620d"/>
            </g>
            <g x-show="parallel">
                <path d="M163 24H284V60 M284 116V152H163 M163 24V60 M163 116V152"/>
                <circle cx="163" cy="24" r="3" fill="#13241f"/>
                <circle cx="163" cy="152" r="3" fill="#13241f"/>
                <rect x="152" y="60" width="22" height="56" stroke="var(--widget-accent)"/>
                <rect x="273" y="60" width="22" height="56" stroke="#92620d"/>
            </g>
        </g>
        <text x="84" y="73">+</text>
        <text x="84" y="110">−</text>
        <text x="40" y="94" text-anchor="end" x-text="fmt(voltage) + ' V'"></text>
        <text :x="parallel ? 182 : 303" :y="parallel ? 94 : 64" fill="var(--widget-accent)">R₁</text>
        <text x="303" :y="parallel ? 94 : 124" fill="#92620d">R₂</text>
    </svg>
    <div class="grid gap-3 text-sm sm:grid-cols-3">
        @foreach (['voltage' => ['Bron', 'V', 1, 12], 'r1' => ['R₁', 'Ω', 100, 1000], 'r2' => ['R₂', 'Ω', 100, 1000]] as $key => [$label, $unit, $step, $max])
            <label>{{ $label }} <strong x-text="fmt({{ $key }})"></strong> {{ $unit }}
                <input type="range" min="{{ $step }}" max="{{ $max }}" step="{{ $step }}" x-model.number="{{ $key }}"
                       aria-label="{{ $label }} in {{ $unit }}" class="mt-1 block w-full">
            </label>
        @endforeach
    </div>
    <div class="mt-4 rounded-lg bg-mist p-3 text-sm tabular-nums" aria-live="polite">
        <div class="mb-3">Vervangingsweerstand <strong x-text="fmt(resistance)"></strong> Ω</div>
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
            @foreach (['R₁', 'R₂', 'Bron'] as $i => $label)
                <div>
                    <strong>{{ $label }}</strong>
                    @foreach (['voltage' => 'V', 'current' => 'mA', 'power' => 'mW'] as $key => $unit)
                        <div>
                            <span x-text="fmt(rows[{{ $i }}].{{ $key }})"></span> {{ $unit }}
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>
</x-widget>
