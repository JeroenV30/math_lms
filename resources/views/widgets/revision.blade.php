<x-widget title="Twee versies vergelijken" component="revision" :config="collect($params)->only(['text'])->all()">
    <p x-cloak x-show="!valid" class="text-sm text-danger">Geef een brontekst van maximaal 400 tekens op.</p>
    <template x-if="valid">
        <div class="space-y-4 text-sm">
            <label class="block">Bewerk de tekst
                <textarea x-model="draft" :maxlength="limit" rows="5" spellcheck="false"
                          class="mt-1 block w-full rounded-md border border-line-strong bg-paper p-2 text-base text-ink focus:border-accent"></textarea>
            </label>
            <div class="flex flex-wrap justify-between gap-x-2 text-xs text-muted">
                <span>Je versie blijft op deze pagina en wordt niet opgeslagen.</span>
                <span x-text="draft.length + ' / ' + limit"></span>
            </div>
            <div class="space-y-3 rounded-lg bg-mist p-3 [overflow-wrap:anywhere]">
                <div>
                    <strong>Oorspronkelijk · geschrapt</strong>
                    <div class="mt-1 whitespace-pre-wrap text-base"><template x-for="(part, i) in changes.before" :key="i"><span :class="part.changed && 'bg-[#ffe1d1] text-[#803414] line-through'" x-text="part.text"></span></template></div>
                </div>
                <div>
                    <strong>Herschreven · toegevoegd</strong>
                    <div class="mt-1 whitespace-pre-wrap text-base"><template x-for="(part, i) in changes.after" :key="i"><span :class="part.changed && 'bg-[#d6e5fe] text-[#1a438e] underline'" x-text="part.text"></span></template></div>
                </div>
            </div>
            <div class="text-xs text-muted">Verplaatste woorden kunnen op beide plaatsen gemarkeerd zijn. Alleen spaties of witregels veranderen geeft geen markering.</div>
        </div>
    </template>
</x-widget>
