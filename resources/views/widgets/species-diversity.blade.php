<x-widget title="Verdeling van 100 waarnemingen" component="speciesDiversity">
    <svg :view-box.camel="'0 0 342 86'" class="w-full" role="img"
         :aria-label="'Aantal waarnemingen per soort van A tot en met D: ' + counts.join(', ')">
        <g x-html="marks"></g>
    </svg>
    <dl class="mt-3 grid grid-cols-4 gap-1 text-center text-sm font-medium tabular-nums">
        @foreach (['● A' => 'var(--widget-accent)', '■ B' => '#08665d', '▲ C' => '#92620d', '◆ D' => '#763690'] as $label => $color)
            <div style="color: {{ $color }}">
                <dt>{{ $label }}</dt>
                <dd x-text="counts[{{ $loop->index }}]"></dd>
            </div>
        @endforeach
    </dl>
    <label class="mt-4 block text-sm">Aandeel van soort A <strong x-text="counts[0] + '%'"></strong>
        <input type="range" min="0" max="25" step="1" x-model.number="shift" aria-label="Aandeel van soort A"
               :aria-valuetext="counts[0] + ' procent'" class="mt-2 block w-full">
    </label>
    <dl class="mt-4 space-y-2 rounded-lg bg-mist p-3 text-sm tabular-nums" aria-live="polite">
        <div class="flex flex-wrap justify-between gap-x-2">
            <dt>Aantal soorten</dt><dd class="font-semibold" x-text="richness"></dd>
        </div>
        <div class="flex flex-wrap justify-between gap-x-2">
            <dt>Kans op twee verschillende soorten</dt><dd class="font-semibold" x-text="percent"></dd>
        </div>
    </dl>
</x-widget>
