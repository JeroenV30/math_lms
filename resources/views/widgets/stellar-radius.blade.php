<x-widget title="De straal van een modelster" component="stellarRadius">
    <div class="text-sm font-medium">Lichtkracht (× zon)</div>
    <svg :view-box.camel="'0 0 372 284'" class="w-full" font-size="16" fill="#334155" role="img"
         :aria-label="'HR-diagram. Vergeleken met de zon is de temperatuur ' + fmt(temperature) + ' keer, de lichtkracht ' + fmt(luminosity) + ' keer en de straal ' + fmt(radius) + ' keer zo groot.'">
        <g stroke="#cbd5e1" fill="none">
            <path d="M68 22H348 M68 74H348 M68 126H348 M68 178H348 M68 230H348"/>
            <path d="M68 22V230 M148 22V230 M228 22V230 M308 22V230 M348 22V230"/>
        </g>
        <g text-anchor="end">
            <text x="60" y="27">10.000</text>
            <text x="60" y="79">100</text>
            <text x="60" y="131">1</text>
            <text x="60" y="183">0,01</text>
            <text x="60" y="235">0,0001</text>
        </g>
        <g text-anchor="middle">
            <text x="68" y="251">4</text>
            <text x="148" y="251">3</text>
            <text x="228" y="251">2</text>
            <text x="308" y="251">1</text>
            <text x="348" y="251">0,5</text>
            <text x="208" y="278">Effectieve temperatuur (× zon)</text>
        </g>
        <polyline :points="solarRadiusCurve" fill="none" stroke="#14685f" stroke-width="2.5"/>
        <path :d="'M68 ' + y + 'H' + x + 'V230'" fill="none" stroke="#934018" stroke-dasharray="4 3"/>
        <circle :cx="x" :cy="y" r="6" fill="#a94512" stroke="white" stroke-width="1.5"/>
    </svg>
    <div class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-sm font-medium">
        <span class="text-[#14685f]">Lijn · één zonnestraal</span>
        <span class="text-[#934018]">Punt · modelster</span>
    </div>
    <div class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
        <label>Temperatuur <strong x-text="fmt(temperature)"></strong> × zon
            <input type="range" dir="rtl" min="0.5" max="4" step="0.05" x-model.number="temperature" aria-label="Temperatuur in zonnetemperaturen" class="mt-2 block w-full">
        </label>
        <label>Lichtkracht <strong x-text="fmt(luminosity)"></strong> × zon
            <input type="range" min="-4" max="4" step="0.1" x-model.number="exponent" aria-label="Lichtkracht in zonnelichtkrachten" :aria-valuetext="fmt(luminosity)" class="mt-2 block w-full">
        </label>
    </div>
    <div class="mt-4 flex flex-wrap justify-between gap-2 rounded-lg bg-mist p-3 text-sm tabular-nums" aria-live="polite">
        <span>Straal van de ster</span><strong x-text="fmt(radius) + ' × zonnestraal'"></strong>
    </div>
</x-widget>
