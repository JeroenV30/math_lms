<x-widget title="Spreiding van de zeebodem" component="seafloor">
    <svg :view-box.camel="'0 0 372 148'" class="w-full" font-size="16" fill="#334155" role="img"
         :aria-label="'Basalt van ' + age + ' miljoen jaar oud ligt ' + westKm + ' km ten westen en ' + eastKm + ' km ten oosten van de rugas.'">
        <g text-anchor="middle" font-weight="600">
            <text x="54" y="23">West</text>
            <text x="186" y="23">Rugas</text>
            <text x="318" y="23">Oost</text>
        </g>
        <rect x="26" y="42" width="320" height="48" fill="#edf2f7"/>
        <g x-html="bands"></g>
        <path d="M186 31V92" stroke="#98421d" stroke-width="3"/>
        <g stroke="#183451" stroke-width="3">
            <path :transform="'translate(' + (186 - westKm * 0.4) + ' 0)'" d="M0 37V94"/>
            <path :transform="'translate(' + (186 + eastKm * 0.4) + ' 0)'" d="M0 37V94"/>
        </g>
        <path d="M26 104H346 M26 100v9 M106 100v9 M186 100v9 M266 100v9 M346 100v9" stroke="#64748b"/>
        <g text-anchor="middle">
            <text x="26" y="130">400</text>
            <text x="106" y="130">200</text>
            <text x="186" y="130">0 km</text>
            <text x="266" y="130">200</text>
            <text x="346" y="130">400</text>
        </g>
    </svg>
    <div class="grid gap-3 text-sm sm:grid-cols-2">
        @foreach (['west' => 'Westflank', 'east' => 'Oostflank'] as $side => $label)
            <label>{{ $label }} <strong x-text="fmt({{ $side }})"></strong> cm/jaar
                <input type="range" min="0.5" max="4" step="0.5" x-model.number="{{ $side }}" aria-label="{{ $label }} in cm per jaar" class="mt-2 block w-full">
            </label>
        @endforeach
        <label class="sm:col-span-2">Ouderdom <strong x-text="age"></strong> miljoen jaar
            <input type="range" min="1" max="10" x-model.number="age" aria-label="Ouderdom in miljoenen jaren" class="mt-2 block w-full">
        </label>
    </div>
    <dl class="mt-4 grid grid-cols-2 gap-3 rounded-lg bg-mist p-3 text-sm tabular-nums sm:grid-cols-4" aria-live="polite">
        <div><dt>West</dt><dd class="font-semibold" x-text="westKm + ' km'"></dd></div>
        <div><dt>Oost</dt><dd class="font-semibold" x-text="eastKm + ' km'"></dd></div>
        <div><dt>Tussenafstand</dt><dd class="font-semibold" x-text="span + ' km'"></dd></div>
        <div><dt>Volle snelheid</dt><dd class="font-semibold" x-text="fmt(speed) + ' cm/jaar'"></dd></div>
    </dl>
</x-widget>
