<x-widget title="Twee zoekmethoden" component="searchSteps">
    <div class="space-y-4 text-sm tabular-nums">
        <label class="block">
            <span class="flex justify-between gap-2">Zoek het getal <strong x-text="target"></strong></span>
            <input type="range" min="1" max="50" step="1" x-model.number="target" @input="step = 0" class="block w-full" aria-label="Gezocht getal">
        </label>
        <div class="flex flex-wrap gap-2">
            <button type="button" class="btn btn-primary" @click="next()" :disabled="finished">Volgende stap</button>
            <button type="button" class="btn btn-secondary" @click="previous()" :disabled="!step">Terug</button>
            <button type="button" class="btn btn-secondary" @click="step = 0" :disabled="!step">Opnieuw</button>
        </div>
        <p>Lees van links naar rechts, rij voor rij. Blauw is de laatste controle. Doorgestreepte getallen vallen af. Groen markeert een treffer.</p>
        <p class="sr-only" x-text="'Gesorteerde lijst: ' + values.join(', ')"></p>
        <div class="grid gap-3 sm:grid-cols-2" aria-live="polite">
            <template x-for="search in searches" :key="search.name">
                <div class="min-w-0 space-y-2 rounded-md bg-mist p-3">
                    <div class="flex flex-wrap justify-between gap-1">
                        <strong x-text="search.name"></strong>
                        <span x-text="'Bekeken: ' + search.count"></span>
                    </div>
                    <div class="grid grid-cols-5 gap-1" aria-hidden="true">
                        <template x-for="(value, index) in values" :key="value">
                            <span class="rounded-sm py-1 text-center"
                                  :class="{
                                      'bg-[#204bad] text-white font-bold': state(search, index) === 'checked',
                                      'bg-[#226335] text-white font-bold': state(search, index) === 'found',
                                      'line-through text-muted': state(search, index) === 'out',
                                      'bg-white': state(search, index) === 'open',
                                  }" x-text="value"></span>
                        </template>
                    </div>
                    <p class="text-xs" x-text="search.path"></p>
                    <p class="font-semibold" x-text="step ? search.status : 'Klaar om te zoeken'"></p>
                </div>
            </template>
        </div>
    </div>
</x-widget>
