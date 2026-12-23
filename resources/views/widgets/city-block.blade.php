<x-widget title="Eén terrein, drie bouwvormen" component="cityBlock">
    <div class="space-y-4 text-sm">
        <fieldset>
            <legend class="mb-1">Kies een plattegrond</legend>
            <div class="flex flex-wrap gap-2">
                @foreach (['court' => 'Bouwblok', 'rows' => 'Twee stroken', 'tower' => 'Toren'] as $mode => $label)
                    <button type="button" class="btn" :class="plan === '{{ $mode }}' ? 'btn-primary' : 'btn-secondary'"
                            :aria-pressed="plan === '{{ $mode }}'" @click="plan = '{{ $mode }}'">{{ $label }}</button>
                @endforeach
            </div>
        </fieldset>
        <div class="flex flex-wrap items-center justify-center gap-5">
            <div class="grid aspect-square w-full max-w-48 grid-cols-6 gap-0.5 border border-line-strong p-0.5" role="img"
                 :aria-label="{court: 'Een gesloten blok rond een binnenplaats', rows: 'Twee parallelle stroken met ruimte ertussen', tower: 'Een vierkante toren in het midden'}[plan]">
                <template x-for="(built, index) in cells" :key="index">
                    <div class="aspect-square" :class="built ? 'bg-[#204bad]' : 'bg-[#e4ebf3]'"></div>
                </template>
            </div>
            <dl class="min-w-0 flex-auto space-y-2 tabular-nums" aria-live="polite" aria-atomic="true">
                <div class="flex flex-wrap justify-between gap-1"><dt>Bouwlagen</dt><dd x-text="floors"></dd></div>
                <div class="flex flex-wrap justify-between gap-1"><dt>Bebouwde grond</dt><dd x-text="area(footprint)"></dd></div>
                <div class="flex flex-wrap justify-between gap-1"><dt>Open grond</dt><dd x-text="area(openArea)"></dd></div>
                <div class="flex flex-wrap justify-between gap-1 border-t border-line pt-2 font-semibold"><dt>Alle vloeren</dt><dd x-text="area(total)"></dd></div>
            </dl>
        </div>
        <p>Elk vak is 10 × 10 meter. De blauwe vakken zijn bebouwd. Alle bouwlagen van dezelfde variant hebben dezelfde plattegrond.</p>
    </div>
</x-widget>
