<x-widget title="De maan vanuit twee gezichtspunten" component="moonPhases" :config="['angle' => $params['angle'] ?? 60]">
    <div class="grid grid-cols-2 divide-x divide-white/15 rounded-lg bg-[#122440] py-3 text-center text-xs text-white sm:text-sm">
        <div>
            <div class="font-medium">Van bovenaf</div>
            <svg :view-box.camel="'-110 -100 220 200'" class="mx-auto w-full max-w-64" role="img"
                 :aria-label="`De maan staat ${angle} graden tegen de klok in vanaf de zonrichting`">
                <g stroke="#f6c971" stroke-width="1.5" fill="none">
                    <path d="M106 -40H84l5 -4m-5 4 5 4M106 0H94l5 -4m-5 4 5 4M106 40H84l5 -4m-5 4 5 4"/>
                </g>
                <circle r="76" stroke="#7991b1" stroke-dasharray="3 4" fill="none"/>
                <path d="M-39 -65a76 76 0 0 0 -26 26l-1 -10m1 10 9 -3" stroke="#bbcee4" stroke-width="2" fill="none"/>
                <line :x2="x" :y2="y" stroke="#cedeef" stroke-width="1.5"/>
                <circle r="22" fill="#204676" stroke="#90c8f9"/>
                <path d="M0 -22A22 22 0 0 1 0 22Z" fill="#60a8e8"/>
                <path d="M0 -17L7 -15 12 -9 6 -5 11 2 17 4 10 10 7 17 2 13 0 4Z" fill="#94d6bf"/>
                <g :transform="`translate(${x} ${y})`">
                    <circle r="12" fill="#354665" stroke="#d1dce9" stroke-width="1.5"/>
                    <path d="M0 -12A12 12 0 0 1 0 12Z" fill="#fff1cd"/>
                </g>
            </svg>
            <div class="text-[#ffdb94]">← Zonlicht</div>
        </div>
        <div>
            <div class="font-medium">Vanaf de aarde</div>
            <svg :view-box.camel="'-110 -100 220 200'" class="mx-auto w-full max-w-64" role="img"
                 :aria-label="`${phase}, ${percentage} van de schijf verlicht`">
                <circle r="72" fill="#293d5d"/>
                <path :d="lightPath" :transform="angle > 180 ? 'scale(-1 1)' : null" fill="#fff1cd"/>
                <circle r="72" fill="none" stroke="#b2c1d9" stroke-width="1"/>
            </svg>
            <div class="tabular-nums text-[#ffdb94]" x-text="percentage + ' verlicht'"></div>
        </div>
    </div>
    <div class="mt-4 flex flex-wrap items-baseline justify-between gap-x-3 gap-y-1">
        <strong class="text-ink" x-text="phase"></strong>
        <span class="text-sm text-muted tabular-nums" x-text="days + ' dagen na nieuwe maan'"></span>
    </div>
    <label class="mt-2 flex items-center gap-3">
        <span class="sr-only">Hoek vanaf nieuwe maan</span>
        <input type="range" min="0" max="360" step="5" x-model.number="angle"
               :aria-valuetext="`${angle} graden, ${phase}, ${percentage} verlicht`" class="h-8 min-w-0 flex-1">
        <span class="w-10 text-right font-semibold text-accent tabular-nums" x-text="angle + '°'"></span>
    </label>
    <div class="mt-2 grid grid-cols-2 gap-2 text-sm sm:grid-cols-4">
        @foreach ([0 => 'Nieuwe maan', 90 => 'Eerste kwartier', 180 => 'Volle maan', 270 => 'Laatste kwartier'] as $angle => $label)
            <button type="button" @click="angle = {{ $angle }}"
                    :aria-pressed="angle % 360 === {{ $angle }}"
                    class="rounded-md border border-line-strong px-1 py-2 leading-snug text-ink hover:border-accent aria-pressed:border-accent aria-pressed:bg-accent-soft aria-pressed:text-accent-dark">{{ $label }}</button>
        @endforeach
    </div>
</x-widget>
