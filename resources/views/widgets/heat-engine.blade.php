<x-widget title="De grens van Carnot" component="heatEngine">
    <div class="space-y-4 text-sm tabular-nums">
        <p>Per cyclus neemt de motor 1.000 kJ warmte op. Beide reservoirs blijven op de ingestelde temperatuur.</p>
        <div class="space-y-3">
            <label class="block">
                <span class="flex flex-wrap justify-between gap-x-2">
                    Warm reservoir <strong x-text="hot + ' K'"></strong>
                </span>
                <input type="range" min="500" max="1000" step="10" x-model.number="hot" aria-label="Temperatuur warm reservoir in kelvin" class="block w-full">
            </label>
            <label class="block">
                <span class="flex flex-wrap justify-between gap-x-2">
                    Koud reservoir <strong x-text="cold + ' K'"></strong>
                </span>
                <input type="range" min="250" max="450" step="10" x-model.number="cold" aria-label="Temperatuur koud reservoir in kelvin" class="block w-full">
            </label>
            <label class="block">
                <span class="flex flex-wrap justify-between gap-x-2">
                    Gevraagde arbeid <strong x-text="requested + ' kJ'"></strong>
                </span>
                <input type="range" min="10" max="1000" step="10" x-model.number="requested" aria-label="Gevraagde arbeid in kilojoule" class="block w-full">
            </label>
        </div>
        <div class="space-y-2 rounded-md bg-mist p-3" aria-live="polite">
            <div class="flex flex-wrap justify-between gap-x-2 font-semibold">
                <span>Maximaal rendement</span>
                <span x-text="format(limit * 100) + ' %'"></span>
            </div>
            <div class="relative flex h-5 rounded-sm border border-line" aria-hidden="true">
                <div class="rounded-l-sm bg-[var(--widget-accent)]" :style="{width: limit * 100 + '%'}"></div>
                <div class="grow rounded-r-sm bg-[#92620d]"></div>
                <div class="absolute -top-1 -bottom-1 w-0.5 -translate-x-1/2 bg-ink ring-2 ring-white" :style="{left: requested / input * 100 + '%'}"></div>
            </div>
            <dl class="text-xs">
                <div class="flex flex-wrap justify-between gap-x-2 text-[color:var(--widget-accent)]"><dt>Arbeid bij de grens</dt><dd x-text="format(maxWork) + ' kJ'"></dd></div>
                <div class="flex flex-wrap justify-between gap-x-2 text-[#92620d]"><dt>Afvoer bij de grens</dt><dd x-text="format(minHeat) + ' kJ'"></dd></div>
                <div class="mt-1 flex flex-wrap justify-between gap-x-2"><dt>Streep bij het doel</dt><dd x-text="format(requested / input * 100) + ' %'"></dd></div>
            </dl>
            <p class="border-t border-line pt-2" x-text="verdict"></p>
        </div>
    </div>
</x-widget>
