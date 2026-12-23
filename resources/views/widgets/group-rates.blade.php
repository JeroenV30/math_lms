<x-widget title="Twee groepen vergelijken" component="groupRates" :config="collect($params)->only(['a', 'b', 'na', 'nb'])->all()">
    <p x-cloak x-show="!valid" class="text-sm text-danger">Controleer de aantallen en de groepsgrootten.</p>
    <template x-if="valid">
        <div>
            <fieldset class="flex flex-wrap gap-x-4 gap-y-2 text-sm">
                <legend class="mb-2 font-semibold">Toon de aantallen</legend>
                @foreach ([0 => 'Absoluut', 1000 => 'Per 1.000', 10000 => 'Per 10.000'] as $base => $label)
                    <label class="inline-flex items-center gap-1.5">
                        <input type="radio" x-model.number="base" value="{{ $base }}">
                        {{ $label }}
                    </label>
                @endforeach
            </fieldset>
            <div class="mt-4 space-y-4 text-sm tabular-nums" aria-live="polite">
                <template x-for="group in groups" :key="group.label">
                    <div>
                        <div class="mb-1 flex flex-wrap items-baseline justify-between gap-x-2">
                            <span x-text="group.label + ' (' + fmt(group.count) + ' / ' + fmt(group.size) + ')'"></span>
                            <strong x-text="fmt(group.value)"></strong>
                        </div>
                        <div class="h-5 overflow-hidden rounded-sm bg-mist" aria-hidden="true">
                            <div class="h-full" :style="{width: group.width, backgroundColor: group.label === 'A' ? '#204bad' : '#08665d'}"></div>
                        </div>
                    </div>
                </template>
                <p class="rounded-lg bg-mist p-3 text-center">Verhouding A / B<br><strong x-text="fmt(ratio)"></strong></p>
            </div>
        </div>
    </template>
</x-widget>
