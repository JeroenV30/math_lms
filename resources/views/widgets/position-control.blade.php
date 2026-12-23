<x-widget title="Positie regelen" component="positionControl">
    <div class="flex flex-wrap justify-between gap-2 text-sm font-medium">
        <span class="text-accent">● Positie (cm)</span>
        <span class="text-[#9c571b]">┄ Doel <span x-text="target"></span> cm</span>
    </div>
    <svg :view-box.camel="'0 0 408 246'" class="mt-2 w-full" font-size="16" fill="#334155"
         role="img" :aria-label="'Posities in cm vanaf stap 0 tot en met 6. ' + positions.map(fmt).join(' → ')"
         x-html="svg"></svg>
    <div class="text-center text-sm">Stap</div>
    <div class="mt-4 grid gap-3 sm:grid-cols-2">
        <label>Versterking K <strong class="text-ink" x-text="fmt(gain)"></strong>
            <input class="mt-2 block w-full" type="range" min="0" max="2.2" step="0.1" x-model.number="gain" aria-label="Versterking K">
        </label>
        <label>Bekijk stap <strong class="text-ink" x-text="step"></strong>
            <input class="mt-2 block w-full" type="range" min="1" max="6" step="1" x-model.number="step" aria-label="Bekijk stap">
        </label>
    </div>
    <dl class="mt-4 grid grid-cols-2 gap-3 rounded-lg bg-mist p-3 text-sm tabular-nums sm:grid-cols-4" aria-live="polite">
        @foreach (['before' => 'Beginpositie', 'error' => 'Beginfout', 'change' => 'Verplaatsing', 'after' => 'Eindpositie'] as $value => $label)
            <div>
                <dt class="text-muted">{{ $label }}</dt>
                <dd class="font-semibold text-ink"><span x-text="fmt({{ $value }})"></span> cm</dd>
            </div>
        @endforeach
    </dl>
</x-widget>
