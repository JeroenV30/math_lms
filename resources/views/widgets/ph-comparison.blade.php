<x-widget title="Twee pH-waarden vergelijken" component="phComparison">
    <div class="grid gap-4 text-sm">
        @foreach (['a' => 'A', 'b' => 'B'] as $key => $label)
            <label>
                <span class="flex flex-wrap justify-between gap-2">
                    <strong>Monster {{ $label }} · pH <span x-text="fmt({{ $key }})"></span></strong>
                    <span>Activiteit 10<sup x-text="fmt(-{{ $key }} || 0)"></sup></span>
                </span>
                <input type="range" min="0" max="14" step="0.1" class="mt-2 block w-full"
                       x-model.number="{{ $key }}" aria-label="pH van monster {{ $label }}">
            </label>
        @endforeach
    </div>
    <div class="mt-4 rounded-lg bg-mist p-3 text-sm">
        <p class="mb-2 font-medium">Activiteit op een lineaire schaal</p>
        @foreach (['a' => 'A', 'b' => 'B'] as $key => $label)
            <div class="flex items-center gap-3" aria-hidden="true">
                <span class="w-4">{{ $label }}</span>
                <div class="h-3 flex-1 overflow-hidden rounded-sm bg-white">
                    <div class="h-full {{ $key === 'a' ? 'bg-accent' : 'bg-[#9c571b]' }}" :style="{ width: width('{{ $key }}') }"></div>
                </div>
            </div>
        @endforeach
        <p class="mt-3 tabular-nums" aria-live="polite">
            <span x-show="difference === 0">De activiteiten zijn gelijk.</span>
            <span x-show="difference !== 0">De activiteit in <strong x-text="larger"></strong> is
                <strong><span x-text="factor"></span> keer</strong> zo groot als in <strong x-text="smaller"></strong>.</span>
        </p>
    </div>
</x-widget>
