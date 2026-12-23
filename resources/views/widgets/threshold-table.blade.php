<x-widget title="Kies de beslisgrens" component="thresholdTable" :config="collect($params)->only(['scores', 'labels'])->all()">
    <p x-cloak x-show="!valid" class="text-sm text-danger">Geef voor elke score van 0 tot 100 een label 0 of 1.</p>
    <template x-if="valid">
        <div class="space-y-4 text-sm tabular-nums">
            <label class="block">
                <span class="flex flex-wrap justify-between gap-x-2">Voorspel 1 vanaf score <strong x-text="threshold"></strong></span>
                <input type="range" min="0" max="101" step="1" x-model.number="threshold" class="block w-full" aria-label="Beslisgrens">
            </label>
            <div class="space-y-1">
                <div class="grid grid-cols-3 gap-1 text-center text-xs font-semibold">
                    <span>Score</span><span>Werkelijk</span><span>Voorspeld</span>
                </div>
                <template x-for="(row, i) in rows" :key="i">
                    <div class="grid grid-cols-3 gap-1 rounded-sm py-0.5 text-center" :class="row.correct ? 'bg-mist' : 'bg-danger-soft text-danger'">
                        <span x-text="row.value"></span>
                        <span x-text="row.expected"></span>
                        <span x-text="row.predicted + (row.correct ? '' : ' · fout')"></span>
                    </div>
                </template>
            </div>
            <div aria-live="polite" class="space-y-3">
                <div class="flex flex-wrap justify-between gap-x-2 text-xs">
                    <span x-text="'Onterecht 1: ' + counts.fp"></span>
                    <span x-text="'Gemiste enen: ' + counts.fn"></span>
                </div>
                <dl class="space-y-1 border-t border-line pt-2">
                    <template x-for="measure in measures" :key="measure.name">
                        <div class="flex flex-wrap justify-between gap-x-2">
                            <dt x-text="measure.name"></dt>
                            <dd class="font-semibold" x-text="measure.d ? measure.n + '/' + measure.d + ' · ' + ratio(measure.n, measure.d) : ratio(measure.n, measure.d)"></dd>
                        </div>
                    </template>
                </dl>
            </div>
        </div>
    </template>
</x-widget>
