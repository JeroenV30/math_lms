<x-widget title="Boxplot en spreiding" component="boxplot" :config="['values' => $params['values'] ?? '2; 4; 4; 4; 5; 5; 7; 9']">
    <label class="block text-sm font-medium" x-id="['boxplot-values']" :for="$id('boxplot-values')">
        Waarden, gescheiden door puntkomma’s
        <input type="text" class="num-input mt-2 w-full" x-model="input" :id="$id('boxplot-values')" placeholder="2; 4; 6; 8">
    </label>
    <p class="mt-2 text-xs text-muted">Maximaal 100 getallen. Bij een oneven aantal wordt de middelste waarde buiten de kwartielhelften gehouden. De snorren lopen naar minimum en maximum.</p>
    <svg :view-box.camel="'0 20 620 92'" class="mt-4 w-full" role="img" aria-label="Boxplot van de ingevoerde waarden" x-html="svg" x-show="stats"></svg>
    <dl class="mt-2 grid grid-cols-[repeat(auto-fit,minmax(4.5rem,1fr))] gap-2 rounded-lg bg-mist p-2 text-sm tabular-nums [overflow-wrap:anywhere]" x-show="stats">
        @foreach (['min' => 'Min.', 'q1' => 'Q₁', 'median' => 'Mediaan', 'q3' => 'Q₃', 'max' => 'Max.'] as $key => $label)
            <div><dt>{{ $label }}</dt><dd class="font-semibold" x-text="fmt(stats?.{{ $key }})"></dd></div>
        @endforeach
    </dl>
    <p x-show="!stats" class="text-sm text-muted">Vul minstens één getal in.</p>
    <dl class="mt-3 grid grid-cols-[repeat(auto-fit,minmax(min(100%,14rem),1fr))] gap-3 text-sm [overflow-wrap:anywhere]" x-show="stats">
        <div><dt>Aantal</dt><dd class="font-semibold" x-text="stats?.n"></dd></div>
        <div><dt>Gemiddelde</dt><dd class="font-semibold" x-text="fmt(stats?.mean)"></dd></div>
        <div><dt>Interkwartielafstand</dt><dd class="font-semibold" x-text="fmt(stats?.iqr)"></dd></div>
        <div><dt>Populatievariantie (delen door n)</dt><dd class="font-semibold" x-text="fmt(stats?.variance)"></dd></div>
        <div><dt>Populatiestandaardafwijking</dt><dd class="font-semibold" x-text="fmt(stats?.sd)"></dd></div>
        <div><dt>Steekproefstandaardafwijking (delen door n − 1)</dt><dd class="font-semibold" x-text="fmt(stats?.sampleSd)"></dd></div>
    </dl>
</x-widget>
