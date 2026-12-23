<x-widget title="Twee verdelingen vergelijken" component="distribution" :config="collect($params)->only(['equal', 'first', 'second'])->all()">
    <p x-cloak x-show="!valid" class="text-sm text-danger">Gebruik gehele aantallen van 0 tot en met 12.</p>
    <template x-if="valid">
        <div class="space-y-4 text-sm tabular-nums">
            <template x-for="(score, index) in scores" :key="index">
                <label class="block">
                    <span class="flex justify-between gap-1">
                        <span x-text="'Verdeling B · persoon ' + (index + 1)"></span>
                        <strong x-text="score"></strong>
                    </span>
                    <input type="range" min="0" max="12" step="1" x-model.number="scores[index]" :aria-label="'Score persoon ' + (index + 1) + ' in B'" class="mt-1 block w-full">
                </label>
            </template>
            <div class="grid gap-3 sm:grid-cols-2" aria-live="polite">
                <template x-for="option in options" :key="option.name">
                    <div class="rounded-md bg-mist p-3">
                        <strong x-text="'Verdeling ' + option.name"></strong>
                        <template x-for="(value, index) in option.scores" :key="index">
                            <div class="my-2">
                                <div class="flex justify-between gap-1 text-xs">
                                    <span x-text="'Persoon ' + (index + 1)"></span>
                                    <span x-text="value"></span>
                                </div>
                                <div class="mt-1 h-3 overflow-hidden rounded-sm bg-line" aria-hidden="true">
                                    <div class="h-full" :class="index ? 'bg-[#98421d]' : 'bg-[#204bad]'" :style="{width: (value / 12 * 100) + '%'}"></div>
                                </div>
                            </div>
                        </template>
                        <dl class="border-t border-line pt-2">
                            <div class="flex justify-between gap-1"><dt>Totaal</dt><dd class="font-semibold" x-text="option.total"></dd></div>
                            <div class="flex justify-between gap-1"><dt>Laagste score</dt><dd class="font-semibold" x-text="option.lowest"></dd></div>
                        </dl>
                    </div>
                </template>
            </div>
        </div>
    </template>
</x-widget>
