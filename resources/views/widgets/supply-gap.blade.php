<x-widget title="Levering in het laatste tijdvak" component="supplyGap" :config="collect($params)->only(['demand', 'wind', 'hours', 'store', 'limits'])->all()">
    <p x-cloak x-show="!valid" class="text-sm text-danger">Controleer de blokduur, vraag en vermogens voor de drie varianten.</p>
    <template x-if="valid">
        <div class="space-y-4 text-sm tabular-nums">
            <p x-text="'Vraag: ' + fmt(demand) + ' MW gedurende ' + fmt(hours) + ' uur.'"></p>
            <label class="block">
                <span class="flex flex-wrap justify-between gap-x-2">Windvermogen <strong x-text="fmt(wind) + ' MW'"></strong></span>
                <input type="range" min="0" :max="demand" step="0.25" x-model.number="wind" aria-label="Windvermogen in megawatt" class="block w-full">
            </label>
            <div class="space-y-3" aria-live="polite">
                <template x-for="option in options" :key="option.name">
                    <div class="space-y-2 rounded-md bg-mist p-3">
                        <div class="flex flex-wrap justify-between gap-x-2">
                            <strong x-text="'Variant ' + option.name"></strong>
                            <span class="font-semibold" :class="option.missing ? 'text-danger' : 'text-[#226335]'"
                                  x-text="option.missing ? fmt(option.missing) + ' MWh tekort' : 'Vraag gedekt'"></span>
                        </div>
                        <div class="flex h-4 overflow-hidden rounded-sm" aria-hidden="true">
                            <div class="bg-[#226335]" :style="{width: wind / demand * 100 + '%'}"></div>
                            <div class="bg-[var(--widget-accent)]" :style="{width: option.battery / demand * 100 + '%'}"></div>
                            <div class="bg-[#70429c]" :style="{width: option.imported / demand * 100 + '%'}"></div>
                            <div class="bg-danger" :style="{width: option.gap / demand * 100 + '%'}"></div>
                        </div>
                        <dl class="grid grid-cols-2 gap-1 text-xs">
                            <div class="text-[#226335]"><dt>Wind</dt><dd x-text="fmt(wind) + ' MW'"></dd></div>
                            <div class="text-[color:var(--widget-accent)]"><dt>Batterij</dt><dd x-text="fmt(option.battery) + ' MW'"></dd></div>
                            <div class="text-[#70429c]"><dt>Invoer</dt><dd x-text="fmt(option.imported) + ' MW'"></dd></div>
                            <div class="text-danger"><dt>Tekort</dt><dd x-text="fmt(option.gap) + ' MW'"></dd></div>
                        </dl>
                    </div>
                </template>
            </div>
        </div>
    </template>
</x-widget>
