<x-widget title="Eén stip toevoegen" component="tapeSteps">
    <div class="space-y-4 text-sm tabular-nums">
        <label class="block">
            <span class="flex justify-between gap-2">Stippen bij de start <strong x-text="initial"></strong></span>
            <input type="range" min="0" max="6" step="1" x-model.number="initial" @input="step = 0" class="block w-full" aria-label="Aantal stippen bij de start">
        </label>
        <div class="grid grid-cols-8 gap-0.5 text-center" aria-hidden="true">
            <template x-for="n in 8" :key="n">
                <div>
                    <div class="mb-1 text-xs text-muted" x-text="n - 1"></div>
                    <div class="grid h-10 place-items-center rounded-sm border text-base"
                         :class="position === n - 1 ? 'border-[var(--widget-accent)] bg-[var(--widget-accent)] text-white' : 'border-line-strong bg-mist'"
                         x-text="n <= count ? '●' : '□'"></div>
                    <div class="mt-1 h-4 text-xs font-bold text-accent" x-text="position === n - 1 ? '▲' : ''"></div>
                </div>
            </template>
        </div>
        <div aria-live="polite" aria-atomic="true">
            <div class="flex justify-between gap-2">
                <strong x-text="'Stap ' + step"></strong>
                <span x-text="stopped ? 'Toestand: Stop' : 'Toestand: Zoek'"></span>
            </div>
            <p x-text="'Kop op vak ' + position + (marked ? ' met stip.' : ' zonder stip.')"></p>
            <p x-text="'Aantal stippen: ' + count"></p>
        </div>
        <div class="flex flex-wrap gap-2">
            <button type="button" class="btn btn-primary" @click="next()" :disabled="stopped">Volgende stap</button>
            <button type="button" class="btn btn-secondary" @click="previous()" :disabled="!step">Terug</button>
            <button type="button" class="btn btn-secondary" @click="step = 0" :disabled="!step">Opnieuw</button>
        </div>
    </div>
</x-widget>
