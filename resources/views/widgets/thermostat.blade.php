<x-widget title="Kamer met thermostaat" component="thermostat">
    <svg :view-box.camel="'0 0 364 264'" class="w-full" font-size="16" fill="#13241f" role="img"
         :aria-label="'Kamertemperatuur na 40 stappen met verwarming ' + finalValue(series.regulated) + ', zonder verwarming ' + finalValue(series.unheated)">
        <text x="42" y="18">Temperatuur (°C)</text>
        <rect x="42" y="52.5" width="300" height="15" fill="#cfdeff"/>
        <path d="M42 30H342 M42 75H342 M42 120H342 M42 165H342 M42 210H342 M42 30V210 M117 30V210 M192 30V210 M267 30V210 M342 30V210" stroke="#cbd5e1" fill="none"/>
        <g text-anchor="end">
            <text x="32" y="36">24</text><text x="32" y="81">18</text>
            <text x="32" y="126">12</text><text x="32" y="171">6</text><text x="32" y="216">0</text>
        </g>
        <g text-anchor="middle">
            <text x="42" y="231">0</text><text x="117" y="231">10</text>
            <text x="192" y="231">20</text><text x="267" y="231">30</text>
            <text x="342" y="231">40</text><text x="192" y="255">Tijdstap</text>
        </g>
        <g fill="none" stroke-width="3" stroke-linejoin="round">
            <polyline :points="line(series.regulated)" stroke="var(--widget-accent)"/>
            <polyline :points="line(series.unheated)" stroke="#92620d" stroke-dasharray="6 4"/>
        </g>
    </svg>
    <label class="mt-3 block text-sm">Buitentemperatuur <strong x-text="outside + ' °C'"></strong>
        <input type="range" min="0" max="18" step="1" x-model.number="outside" aria-label="Buitentemperatuur in graden Celsius" class="mt-2 block w-full">
    </label>
    <div class="mt-4 rounded-lg bg-mist p-3 text-sm tabular-nums" aria-live="polite">
        <p class="mb-1 font-semibold">Na 40 stappen</p>
        <dl class="space-y-1">
            <div class="flex flex-wrap justify-between gap-x-2 text-[color:var(--widget-accent)]">
                <dt><span class="mr-1 inline-block w-5 align-middle border-t-2"></span>Geregeld</dt>
                <dd x-text="finalValue(series.regulated)"></dd>
            </div>
            <div class="flex flex-wrap justify-between gap-x-2 text-[#92620d]">
                <dt><span class="mr-1 inline-block w-5 align-middle border-t-2 border-dashed"></span>Onverwarmd</dt>
                <dd x-text="finalValue(series.unheated)"></dd>
            </div>
            <div class="flex flex-wrap justify-between gap-x-2"><dt>Verwarming aan</dt><dd x-text="series.activeSteps + ' stappen'"></dd></div>
        </dl>
    </div>
</x-widget>
