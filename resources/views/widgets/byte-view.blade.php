<x-widget title="Eén byte, vier lezingen" component="byteView">
    <div class="space-y-4 text-sm tabular-nums">
        <p>Schakel bits aan of uit. Het getal boven elke bit geeft het gewicht aan.</p>
        <div class="grid gap-3 sm:grid-cols-2">
            <template x-for="(group, i) in groups" :key="i">
                <div class="rounded-md bg-mist p-2">
                    <div class="grid grid-cols-4 gap-1">
                        <template x-for="weight in group" :key="weight">
                            <button type="button" class="rounded-sm font-mono hover:bg-line focus-visible:ring-2"
                                    :aria-label="'Bit met gewicht ' + weight + ' ' + bit(weight)" :aria-pressed="bit(weight) === 1"
                                    @click="toggle(weight)">
                                <span class="block py-1 text-xs" x-text="weight"></span>
                                <span class="block rounded-sm border py-1.5 text-lg font-semibold"
                                      :class="bit(weight) ? 'border-[var(--widget-accent)] bg-[var(--widget-accent)] text-white' : 'border-line bg-white text-ink'"
                                      x-text="bit(weight)"></span>
                            </button>
                        </template>
                    </div>
                    <div class="mt-2 text-center font-mono" x-text="'Hex ' + hex[i]"></div>
                </div>
            </template>
        </div>
        <div aria-live="polite" aria-atomic="true">
            <p class="mb-2 break-words font-mono text-xs" x-text="terms + ' = ' + value"></p>
            <dl class="space-y-1">
                <div class="flex flex-wrap justify-between gap-x-2"><dt>Binair</dt><dd class="font-mono" x-text="binary"></dd></div>
                <div class="flex flex-wrap justify-between gap-x-2"><dt>Decimaal</dt><dd class="font-mono" x-text="value"></dd></div>
                <div class="flex flex-wrap justify-between gap-x-2"><dt>Hexadecimaal</dt><dd class="font-mono" x-text="hex"></dd></div>
                <div class="flex flex-wrap justify-between gap-x-2"><dt>ASCII</dt><dd class="font-mono" x-text="ascii"></dd></div>
            </dl>
        </div>
    </div>
</x-widget>
