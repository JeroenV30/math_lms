<x-widget title="Eerste ionisatie-energie" component="ionisation" :config="collect($params)->only('pairs')->all()">
    <div x-show="!valid" class="text-sm text-danger" x-cloak>Controleer de acht paren van elementen en energieën.</div>
    <template x-if="valid">
        <div>
            <div class="flex flex-wrap justify-between gap-2 text-sm font-medium">
                <span>Energie (eV)</span>
                <span class="text-accent">● Periode 2</span>
                <span class="text-[#9c571b]">■ Periode 3</span>
            </div>
            <svg :view-box.camel="'0 0 380 256'" class="mt-2 w-full" font-size="16" fill="#334155"
                 role="img" aria-label="Eerste ionisatie-energie per groep voor periode 2 en 3. Kies een groep om de waarden te lezen."
                 x-html="svg"></svg>
            <label class="mt-2 flex flex-wrap items-center justify-center gap-2 text-sm">Groep
                <select x-model.number="selected" class="rounded-lg border border-line bg-white px-3 py-2">
                    <template x-for="(c, i) in columns" :key="c.group">
                        <option :value="i" x-text="c.group + ' · ' + c.symbols.join(' en ')"></option>
                    </template>
                </select>
            </label>
            <dl class="mt-4 grid grid-cols-1 gap-3 rounded-lg bg-mist p-3 text-sm tabular-nums sm:grid-cols-2" aria-live="polite">
                @foreach (['●', '■'] as $i => $symbol)
                    <div>
                        <dt class="{{ $i ? 'text-[#9c571b]' : 'text-accent' }} font-semibold">
                            {{ $symbol }} <span x-text="column.symbols[{{ $i }}]"></span>
                            <span x-text="fmt(column.energies[{{ $i }}])"></span> eV
                        </dt>
                        <dd x-text="difference({{ $i }})"></dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </template>
</x-widget>
