<x-widget title="De invloed van ontbrekende antwoorden" component="responseBounds" :config="collect($params)->only(['total', 'returned', 'yes'])->all()">
    <p x-cloak x-show="!valid" class="text-sm text-danger">Controleer de aantallen genodigden, antwoorden en ja-stemmen.</p>
    <template x-if="valid">
        <div class="space-y-4 text-sm tabular-nums">
            <div class="flex flex-wrap justify-between gap-x-3">
                <span>Ja onder respondenten</span>
                <strong x-text="positive + ' van ' + answers + ' (' + respondents + ')'"></strong>
            </div>
            <label x-show="missing > 0" class="block">Stel dat van de <span x-text="missing"></span> mensen die niet reageerden er <strong x-text="extra"></strong> ja zouden zeggen.
                <input type="range" min="0" :max="missing" step="1" x-model.number="extra"
                       aria-label="Verondersteld aantal ja bij mensen die niet reageerden" class="mt-2 block w-full">
            </label>
            <div>
                <div class="flex h-7 overflow-hidden rounded-sm" aria-hidden="true">
                    <div class="bg-[var(--widget-accent)]" :style="{width: segments[0]}"></div>
                    <div class="bg-[var(--widget-accent)]/45" :style="{width: segments[1]}"></div>
                    <div class="bg-[#92620d]/45" :style="{width: segments[2]}"></div>
                    <div class="bg-[#92620d]" :style="{width: segments[3]}"></div>
                </div>
                <div class="mt-2 flex flex-wrap justify-between gap-x-3 text-xs">
                    <span class="text-[color:var(--widget-accent)]" x-text="'Ja · ' + (positive + extra)"></span>
                    <span class="text-[#92620d]" x-text="'Nee · ' + (n - positive - extra)"></span>
                </div>
                <p x-show="missing > 0" class="mt-1 text-xs">De lichte delen zijn de veronderstelde antwoorden.</p>
            </div>
            <div class="rounded-lg bg-mist p-3 text-center" aria-live="polite">
                Ja onder alle <span x-text="n"></span> genodigden
                <strong class="block text-xl" x-text="estimate"></strong>
                <span x-show="missing > 0" x-text="'Van ' + lower + ' tot ' + upper"></span>
            </div>
        </div>
    </template>
</x-widget>
