<x-widget title="Twee karren op een baan" component="cartCollision">
    <div class="grid gap-3 text-sm sm:grid-cols-2">
        <label>Massa van B <strong x-text="fmt(massB)"></strong> kg
            <input class="mt-2 block w-full" type="range" min="0.25" max="1.5" step="0.25" x-model.number="massB" aria-label="Massa van B in kilogram">
        </label>
        <label>Tijd <strong x-text="fmt(time)"></strong> s
            <input class="mt-2 block w-full" type="range" min="-0.5" max="0.5" step="0.05" x-model.number="time" aria-label="Tijd in seconden">
        </label>
    </div>
    <fieldset class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-sm">
        <legend class="sr-only">Soort botsing</legend>
        <label><input type="radio" value="true" x-model.boolean="elastic"> Elastisch</label>
        <label><input type="radio" value="false" x-model.boolean="elastic"> Volledig inelastisch</label>
    </fieldset>
    <svg :view-box.camel="'0 0 392 114'" class="my-2 w-full" font-size="16" role="img"
         :aria-label="'Kar A beweegt met ' + fmt(speeds[0]) + ' m/s en kar B met ' + fmt(speeds[1]) + ' m/s. Positief is naar rechts.'">
        <path d="M172 14V77" stroke="#64748b" stroke-dasharray="4 4"/>
        <path d="M5 70H387 M60 87V95 M60 91H172 M172 87V95" stroke="#13241f" stroke-width="2"/>
        <text x="116" y="110" text-anchor="middle" fill="#13241f">1 m</text>
        @foreach (['A', 'B'] as $i => $label)
            <g :transform="'translate(' + positions[{{ $i }}] + ' 0)'">
                <rect x="0" y="30" width="44" height="30" rx="4" fill="{{ $i ? '#92620d' : 'var(--widget-accent)' }}"/>
                <text x="22" y="51" fill="white" text-anchor="middle" font-weight="bold">{{ $label }}</text>
                <circle cx="10" cy="65" r="5" fill="#13241f"/>
                <circle cx="34" cy="65" r="5" fill="#13241f"/>
            </g>
        @endforeach
    </svg>
    <div class="text-sm font-medium" x-text="time < 0 ? 'Vóór de botsing' : (time === 0 ? 'Direct na contact' : 'Na de botsing')"></div>
    <dl class="mt-2 grid grid-cols-2 gap-3 rounded-lg bg-mist p-3 text-sm tabular-nums sm:grid-cols-4" aria-live="polite">
        @foreach (['speeds[0]' => ['Snelheid A', 'm/s'], 'speeds[1]' => ['Snelheid B', 'm/s'], 'momentum' => ['Totale impuls', 'kg·m/s'], 'kinetic' => ['Kinetische energie', 'J']] as $value => [$label, $unit])
            <div>
                <dt class="text-muted">{{ $label }}</dt>
                <dd class="font-semibold text-ink"><span x-text="fmt({{ $value }})"></span> {{ $unit }}</dd>
            </div>
        @endforeach
    </dl>
</x-widget>
