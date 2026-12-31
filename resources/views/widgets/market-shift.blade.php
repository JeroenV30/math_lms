<x-widget title="Vraag, aanbod en evenwicht" component="marketShift" :config="collect($params)->only(['intercept', 'slope'])->all()">
    <p x-cloak x-show="!valid" class="text-sm text-danger">Controleer de parameters van de markt.</p>
    <template x-if="valid">
        <div>
            <svg :view-box.camel="'0 0 348 273'" class="w-full" font-size="15" fill="#13241f" role="img"
                 :aria-label="'Evenwicht bij prijs ' + fmt(price) + ' en hoeveelheid ' + fmt(quantity)">
                <text x="45" y="17">Prijs</text>
                <text x="180" y="266" text-anchor="middle">Hoeveelheid</text>
                @foreach (range(0, 3) as $i)
                    <path d="M45 {{ 29 + $i * 64 }}H315" stroke="#cbd5e1"/>
                    <text x="36" y="{{ 34 + $i * 64 }}" text-anchor="end" x-text="fmt(upper - {{ 2 * $i }})"></text>
                @endforeach
                @foreach (range(0, 5) as $i)
                    <path d="M{{ 45 + $i * 54 }} 29V221" stroke="#cbd5e1"/>
                    <text x="{{ 45 + $i * 54 }}" y="241" text-anchor="middle" x-text="fmt(maxQuantity * {{ $i }} / 5)"></text>
                @endforeach
                <path d="M45 29V221H315" fill="none" stroke="#475569"/>
                <path :d="'M45 ' + y(price) + 'H' + x(quantity) + 'V221'" fill="none" stroke="#475569" stroke-dasharray="4 4"/>
                <polyline :points="line(requested)" stroke="var(--widget-accent)" stroke-width="3"/>
                <polyline :points="line(offered)" stroke="#92620d" stroke-width="3"/>
                <circle :cx="x(quantity)" :cy="y(price)" r="6" fill="#172334" stroke="white" stroke-width="1.5"/>
            </svg>
            <div class="mt-3 space-y-3 text-sm">
                <label class="block text-[color:var(--widget-accent)]">Extra vraag ↘ <strong x-text="demand"></strong>
                    <input type="range" min="0" :max="limit" :step="step" x-model.number="demand" aria-label="Extra vraag bij elke prijs" class="mt-2 block w-full">
                </label>
                <label class="block text-[#92620d]">Extra aanbod ↗ <strong x-text="supply"></strong>
                    <input type="range" min="0" :max="limit" :step="step" x-model.number="supply" aria-label="Extra aanbod bij elke prijs" class="mt-2 block w-full">
                </label>
                <dl class="space-y-1 rounded-lg bg-mist p-3 tabular-nums" aria-live="polite">
                    <div class="flex flex-wrap justify-between gap-x-2"><dt>Evenwichtsprijs</dt><dd class="font-semibold" x-text="fmt(price)"></dd></div>
                    <div class="flex flex-wrap justify-between gap-x-2"><dt>Hoeveelheid</dt><dd class="font-semibold" x-text="fmt(quantity)"></dd></div>
                </dl>
            </div>
        </div>
    </template>
</x-widget>
