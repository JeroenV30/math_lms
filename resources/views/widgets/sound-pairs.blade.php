<x-widget title="Minimale paren zoeken" component="soundPairs" :config="collect($params)->only(['words'])->all()">
    <p x-cloak x-show="!valid" class="text-sm text-danger">Geef verschillende woorden met evenveel klanken op.</p>
    <template x-if="valid">
        <div class="space-y-3 text-sm">
            <label class="flex flex-wrap items-center gap-2">Vergelijk met
                <select x-model.number="focus" @change="restart()" class="rounded-md border bg-white px-2 py-1 text-base">
                    <template x-for="(entry, i) in entries" :key="entry.word">
                        <option :value="i" x-text="entry.word"></option>
                    </template>
                </select>
                <span x-text="'/' + reference.sounds.join('') + '/'" class="text-base"></span>
            </label>
            <fieldset>
                <legend class="mb-2">Kies alle woorden die op precies één klankpositie verschillen.</legend>
                <div class="grid gap-1 sm:grid-cols-2">
                    <template x-for="item in candidates" :key="item.word">
                        <label class="flex flex-wrap items-center gap-x-2 rounded-md bg-mist px-3 py-2">
                            <input type="checkbox" :value="item.word" x-model="picks" :disabled="revealed">
                            <span class="font-semibold" x-text="item.word"></span>
                            <span class="flex gap-1 text-base" x-show="revealed" aria-hidden="true">
                                <template x-for="(sound, index) in item.sounds" :key="index">
                                    <span :class="item.changes.includes(index) && 'font-bold text-[#92620d] underline'" x-text="sound"></span>
                                </template>
                            </span>
                            <span class="sr-only" x-show="revealed" x-text="'/' + item.sounds.join('') + '/' + (item.changes.length ? '. Verschil op positie ' + item.changes.map(i => i + 1).join(', ') : '')"></span>
                            <span x-show="revealed" class="ml-auto text-xs" x-text="item.pair ? 'Minimaal paar' : item.changes.length + ' verschillen'"></span>
                        </label>
                    </template>
                </div>
            </fieldset>
            <div class="flex flex-wrap items-center gap-3">
                <button type="button" class="rounded-md bg-[var(--widget-accent)] px-3 py-2 font-semibold text-white"
                        @click="revealed ? restart() : revealed = true" x-text="revealed ? 'Opnieuw' : 'Vergelijk'"></button>
                <span aria-live="polite" x-text="revealed ? score + ' van ' + candidates.length + ' goed beoordeeld' : ''"></span>
            </div>
        </div>
    </template>
</x-widget>
