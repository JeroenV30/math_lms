<x-widget title="Vijf districten, vijf zetels" component="districtSeats">
    <div class="space-y-3 text-sm tabular-nums">
        <template x-for="d in districts" :key="d.number">
            <div>
                <div class="mb-1 flex flex-wrap items-baseline justify-between gap-x-1">
                    <span x-text="'District ' + d.number"></span>
                    <span class="font-semibold text-[#204bad]" x-text="'A ' + d.a"></span>
                    <span class="font-semibold text-[#98421d]" x-text="'B ' + d.b"></span>
                    <strong class="min-w-10 text-right" x-text="d.winner"></strong>
                </div>
                <div aria-hidden="true" class="relative h-3 overflow-hidden rounded-sm bg-[#98421d]">
                    <div class="h-full bg-[#204bad]" :style="{width: d.a + '%'}"></div>
                    <div class="absolute inset-y-0 left-1/2 border-l-2 border-white"></div>
                </div>
            </div>
        </template>
    </div>
    <label class="mt-4 block text-sm">Concentratie van A in district 1–3
        <input type="range" min="0" max="10" step="1" x-model.number="shift" aria-label="Concentratie van stemmen op A in de eerste drie districten" class="mt-2 block w-full">
    </label>
    <div class="mt-4 rounded-lg bg-mist p-3 text-sm tabular-nums" aria-live="polite">
        <dl class="space-y-2">
            <div class="flex flex-wrap justify-between gap-x-3">
                <dt>Per district</dt><dd class="font-semibold" x-text="'A ' + seats.a + ' · B ' + seats.b"></dd>
            </div>
            <div class="flex flex-wrap justify-between gap-x-3">
                <dt>Evenredig</dt><dd class="font-semibold" x-text="'A ' + proportional.a + ' · B ' + proportional.b"></dd>
            </div>
        </dl>
        <p x-cloak x-show="seats.tied" class="mt-2" x-text="seats.tied + ' zetels onbeslist bij een gelijke stand.'"></p>
    </div>
</x-widget>
