<x-widget title="Temperatuur door de jaren heen" component="climateWindow" :config="collect($params)->only(['first', 'values'])->all()">
    <div x-show="!valid" class="text-sm text-danger" x-cloak>Controleer het beginjaar en de reeks temperatuurafwijkingen.</div>
    <template x-if="valid">
        <div>
            <div class="flex flex-wrap gap-x-4 gap-y-1 text-sm">
                <span class="font-semibold text-[#3855ad]">Jaarafwijking (°C)</span>
                <span class="font-semibold text-[#a94512]">Geselecteerd gemiddelde</span>
            </div>
            <svg :view-box.camel="'0 0 386 216'" class="mt-2 w-full" font-size="16" fill="#334155" role="img"
                 :aria-label="'Jaarafwijkingen van ' + first + ' tot en met ' + last + '. Gemiddelde voor ' + label + ' is ' + temperature" x-html="svg"></svg>
            <fieldset x-id="['period']" class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-sm">
                <legend class="mb-1">Aantal jaren</legend>
                @foreach ([1, 10, 30] as $span)
                    <label class="inline-flex items-center gap-1">
                        <input type="radio" :name="$id('period')" :checked="years === {{ $span }}" @change="setYears({{ $span }})" class="accent-accent">
                        {{ $span }} jaar
                    </label>
                @endforeach
            </fieldset>
            <label class="mt-4 block text-sm">Beginjaar <strong x-text="start"></strong>
                <input type="range" :min="first" :max="last - years + 1" x-model.number="start" aria-label="Beginjaar" class="mt-2 block w-full">
            </label>
            <div class="mt-3 flex flex-wrap justify-between gap-2 rounded-lg bg-mist p-3 text-sm tabular-nums" aria-live="polite">
                <span x-text="label"></span>
                <strong x-text="temperature"></strong>
            </div>
        </div>
    </template>
</x-widget>
