<x-widget title="Volledige opteller" component="fullAdder">
    <div class="space-y-4 text-sm tabular-nums">
        <p>Schakel de drie invoerbits tussen 0 en 1.</p>
        <div class="grid grid-cols-3 gap-2">
            <template x-for="(label, i) in ['A', 'B', 'Inkomende overdracht']" :key="i">
                <button type="button" class="flex flex-col items-center justify-between gap-2 rounded-md border border-line-strong px-1 py-2 text-xs hover:bg-mist focus-visible:ring-2"
                        :aria-pressed="inputs[i] === 1" @click="toggle(i)">
                    <span class="my-auto" x-text="label"></span>
                    <span class="grid size-9 place-items-center rounded-full border text-lg font-bold"
                          :class="inputs[i] ? 'border-[var(--widget-accent)] bg-[var(--widget-accent)] text-white' : 'border-line-strong bg-mist'"
                          x-text="inputs[i]"></span>
                </button>
            </template>
        </div>
        <div aria-live="polite" aria-atomic="true" class="space-y-3">
            <dl class="grid grid-cols-2 gap-2 text-center">
                <div class="flex flex-col justify-between rounded-md bg-history-soft p-2">
                    <dt class="text-xs">Uitgaande overdracht</dt>
                    <dd class="font-mono text-2xl font-bold" x-text="carryOut"></dd>
                </div>
                <div class="flex flex-col justify-between rounded-md bg-accent-soft p-2">
                    <dt class="text-xs">Sombit</dt>
                    <dd class="font-mono text-2xl font-bold" x-text="sum"></dd>
                </div>
            </dl>
            <div class="flex flex-wrap justify-between gap-x-2">
                <span>Decimaal</span>
                <strong class="font-mono" x-text="equation"></strong>
            </div>
        </div>
    </div>
</x-widget>
