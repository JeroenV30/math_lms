<x-widget title="Wanneer zet de tweede stem in?" component="voiceEntries">
    <div class="space-y-4 text-sm">
        <fieldset :disabled="running">
            <legend class="mb-2">Kies een uitvoering</legend>
            <div class="flex flex-wrap gap-2">
                @foreach (['solo' => 'Eén stem', 'together' => 'Tegelijk', 'later' => 'Twee tellen later'] as $value => $label)
                    <button type="button" class="btn" :class="mode === '{{ $value }}' ? 'btn-primary' : 'btn-secondary'"
                            :aria-pressed="mode === '{{ $value }}'" @click="mode = '{{ $value }}'">{{ $label }}</button>
                @endforeach
            </div>
        </fieldset>
        <div class="flex items-stretch gap-0.5 text-center font-medium tabular-nums">
            <div class="grid shrink-0 gap-1 text-left text-xs">
                <span class="leading-6">Tel</span>
                <span class="leading-9">Hoog</span>
                <span class="leading-9">Laag</span>
            </div>
            <template x-for="(notes, index) in pattern" :key="index">
                <div class="grid min-w-0 flex-1 gap-1 rounded" :class="{ 'ring-2 ring-ink': current === index }">
                    <span class="text-xs leading-6 text-muted" x-text="index + 1"></span>
                    <span class="rounded leading-9" :class="notes.high ? 'bg-accent-soft text-accent' : 'text-muted'" x-text="notes.high || '–'"></span>
                    <span class="rounded leading-9" :class="notes.low ? 'bg-history-soft text-history-ink' : 'text-muted'" x-text="notes.low || '–'"></span>
                </div>
            </template>
        </div>
        <p>Een streepje is een rust. De lage stem herhaalt dezelfde melodie een octaaf lager. Elke tel duurt een halve seconde.</p>
        <button type="button" class="btn btn-primary" @click="running ? stop() : play()" x-text="running ? 'Stoppen' : 'Beluisteren'"></button>
        <p role="alert" class="text-danger" x-cloak x-show="failed">Afspelen lukt niet. Je kunt de inzetten ook vergelijken in de twee notenrijen.</p>
    </div>
</x-widget>
