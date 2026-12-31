<x-widget title="Zichtlijnen in het theater" component="stageView">
    <div class="space-y-3 text-sm">
        <fieldset>
            <legend class="mb-1">Kies je plaats in het publiek</legend>
            <div class="grid grid-cols-3 gap-1">
                @foreach ([45 => 'Links', 165 => 'Midden', 285 => 'Rechts'] as $x => $label)
                    <button type="button" class="btn px-1" :class="seat === {{ $x }} ? 'btn-primary' : 'btn-secondary'"
                            :aria-pressed="seat === {{ $x }}" @click="seat = {{ $x }}">{{ $label }}</button>
                @endforeach
            </div>
        </fieldset>
        <svg viewBox="0 0 330 214" class="mx-auto w-full max-w-md rounded-lg bg-[#f7f9fc]" role="img"
             aria-label="Bovenaanzicht van het speelvlak. Je kijkt vanaf de onderste rij naar punt A achter op het toneel.">
            <rect x="14" y="12" width="302" height="144" rx="8" fill="#fff" stroke="#bcccdc" />
            <text x="26" y="34" fill="#52606d" font-size="12">Toneel</text>
            <line x1="165" y1="42" :x2="intersection" y2="117" :stroke="blocked ? '#9a3412' : 'var(--widget-accent)'"
                  :stroke-dasharray="blocked ? '5 4' : 'none'" stroke-width="2.5" />
            <line :x1="intersection" y1="117" :x2="seat" y2="192" stroke="var(--widget-accent)" stroke-width="2.5" />
            <circle cx="165" cy="42" r="13" fill="#13241f"/>
            <text x="165" y="47" fill="#fff" font-size="14" font-weight="700" text-anchor="middle">A</text>
            <line :x1="screen - 30" :x2="screen + 30" y1="117" y2="117" stroke="#9a3412" stroke-width="8"/>
            <text :x="screen" y="104" fill="#9a3412" font-size="13" font-weight="600" text-anchor="middle"
                  stroke="white" stroke-width="4" paint-order="stroke">Scherm</text>
            <circle :cx="intersection" cy="117" r="3" x-show="blocked" fill="#fff"/>
            @foreach ([45, 165, 285] as $x)
                <circle cx="{{ $x }}" cy="192" r="15" :fill="seat === {{ $x }} ? 'var(--widget-accent)' : '#e4e7eb'" />
            @endforeach
            <text :x="seat" y="196" fill="white" font-size="12" font-weight="600" text-anchor="middle">Jij</text>
        </svg>
        <label class="block">Verschuif het scherm
            <input type="range" min="105" max="225" step="10" x-model.number="screen" class="mt-1 block w-full accent-accent"
                   :aria-valuetext="screen === 165 ? 'Midden' : Math.abs(screen - 165) / 10 + ' stappen ' + (screen < 165 ? 'naar links' : 'naar rechts')">
        </label>
        <p class="font-medium" aria-live="polite" x-text="result"></p>
        <p class="text-xs text-muted">Het scherm is ondoorzichtig en hoog genoeg om het zicht te blokkeren. De stippellijn geeft het afgeschermde deel van de zichtlijn aan.</p>
    </div>
</x-widget>
