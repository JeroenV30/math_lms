<x-widget title="Welke regel past?" component="ruleTest">
    <div class="space-y-3 text-sm">
        <form class="space-y-3" @submit.prevent="check()" x-show="!revealed">
            <fieldset>
                <legend>Drie gehele getallen van −999 tot 999</legend>
                <div class="mt-2 grid grid-cols-3 gap-2">
                    @foreach (['Eerste', 'Tweede', 'Derde'] as $i => $position)
                        <input type="number" step="1" min="-999" max="999" required x-model="numbers[{{ $i }}]"
                               aria-label="{{ $position }} getal" class="min-w-0 rounded-md border border-line-strong bg-paper px-1 py-2 text-center text-base text-ink">
                    @endforeach
                </div>
            </fieldset>
            <label class="flex flex-wrap items-center gap-2">Je voorspelling
                <select x-model="prediction" class="rounded-md border border-line-strong bg-paper p-2 text-base text-ink">
                    <option value="">Kies</option>
                    <option value="yes">Past</option>
                    <option value="no">Past niet</option>
                </select>
            </label>
            <button type="submit" :disabled="!ready" class="rounded-md bg-[var(--widget-accent)] px-3 py-2 font-semibold text-white disabled:opacity-50">Toets dit drietal</button>
        </form>
        <div aria-live="polite">
            <template x-if="attempts.length">
                <div class="max-h-60 overflow-y-auto rounded-lg bg-mist p-3" tabindex="0" aria-label="Proeven, nieuwste bovenaan" x-effect="attempts.length; $el.scrollTop = 0">
                    <template x-for="(attempt, index) in attempts" :key="index">
                        <div class="flex flex-wrap justify-between gap-x-3 border-b border-line py-2 last:border-0">
                            <strong class="tabular-nums" x-text="attempt.triple"></strong>
                            <div>
                                <span class="block text-xs" x-text="attempt.expected ? 'Je verwachtte ja' : 'Je verwachtte nee'"></span>
                                <span class="font-semibold" :class="attempt.expected !== attempt.fits && 'text-[#92620d]'" x-text="attempt.fits ? 'Past' : 'Past niet'"></span>
                            </div>
                        </div>
                    </template>
                </div>
            </template>
        </div>
        <button type="button" class="link" x-show="attempts.length && !revealed" @click="revealed = true">Toon de regel</button>
        <div x-cloak x-show="revealed" class="space-y-2" aria-live="polite">
            <div>{{ $params['solution'] ?? '' }}</div>
            <button type="button" class="link" @click="reset()">Opnieuw beginnen</button>
        </div>
    </div>
</x-widget>
