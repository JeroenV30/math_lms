<x-widget title="Eén verhaal, twee volgordes" component="readingOrder" :config="collect($params)->only(['events', 'order'])->all()">
    <p x-cloak x-show="!valid" class="text-sm text-danger">Controleer de fragmenten en hun volgorde.</p>
    <template x-if="valid">
        <div class="space-y-4 text-sm">
            <div class="flex flex-wrap gap-2" role="group" aria-label="Volgorde van de fragmenten">
                <button type="button" class="btn" :class="narrative ? 'btn-primary' : 'btn-secondary'"
                        :aria-pressed="narrative" @click="narrative = true">Vertelvolgorde</button>
                <button type="button" class="btn" :class="!narrative ? 'btn-primary' : 'btn-secondary'"
                        :aria-pressed="!narrative" @click="narrative = false">Tijdsvolgorde</button>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" class="btn btn-secondary" :disabled="count === 1" @click="advance(-1)">Terug</button>
                <span class="tabular-nums" x-text="count + ' van ' + total"></span>
                <button type="button" class="btn btn-secondary" :disabled="count === total" @click="advance(1)">Verder</button>
            </div>
            <div class="space-y-2 font-serif text-base leading-relaxed" aria-live="polite" aria-relevant="additions text">
                <template x-for="(sentence, index) in visible" :key="index">
                    <div class="rounded-lg border-l-4 px-3 py-2" :class="index === count - 1 ? 'border-accent bg-accent-soft' : 'border-line bg-mist'"
                         x-text="sentence"></div>
                </template>
            </div>
        </div>
    </template>
</x-widget>
