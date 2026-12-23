<x-widget title="Verdeling over vijf huishoudens" component="lorenzCurve">
    <svg :view-box.camel="'0 0 344 341'" class="w-full" font-size="15" fill="#334155" role="img"
         :aria-label="'Cumulatieve inkomensaandelen per vijfde van de huishoudens: ' + cumulative.slice(1).join('%, ') + '%'">
        <text x="54" y="17">Inkomensaandeel</text>
        <path d="M54 28H304 M54 78H304 M54 128H304 M54 178H304 M54 228H304 M54 278H304 M54 28V278 M104 28V278 M154 28V278 M204 28V278 M254 28V278 M304 28V278" stroke="#cbd5e1" fill="none"/>
        <g text-anchor="end">
            @foreach ([0, 20, 40, 60, 80, 100] as $pct)
                <text x="46" y="{{ 283 - 2.5 * $pct }}">{{ $pct }}%</text>
            @endforeach
        </g>
        <g text-anchor="middle">
            @foreach ([0, 20, 40, 60, 80, 100] as $pct)
                <text x="{{ 54 + 2.5 * $pct }}" y="301">{{ $pct }}%</text>
            @endforeach
            <text x="179" y="329">Aandeel huishoudens</text>
        </g>
        <polygon :points="points" fill="#204bad" fill-opacity="0.14"/>
        <path d="M54 278L304 28" stroke="#475569" stroke-width="2.5" stroke-dasharray="6 4"/>
        <polyline :points="points" fill="none" stroke="#204bad" stroke-width="3"/>
        @foreach (range(0, 5) as $i)
            <circle cx="{{ 54 + 50 * $i }}" :cy="278 - 2.5 * cumulative[{{ $i }}]" r="4" fill="#204bad"/>
        @endforeach
    </svg>
    <label class="mt-2 block text-sm">Verschil per stap <strong x-text="gap + ' procentpunt'"></strong>
        <input type="range" min="0" max="10" x-model.number="gap" aria-label="Verschil per stap in procentpunten" class="mt-2 block w-full">
    </label>
    <div class="mt-4 space-y-3 rounded-lg bg-mist p-3 text-center text-sm tabular-nums" aria-live="polite">
        <p>Inkomensaandeel per huishouden<br><strong x-text="shares.join('% · ') + '%'"></strong></p>
        <p>Onderste 40% samen<br><strong x-text="cumulative[2] + '%'"></strong></p>
        <p>Gini-coëfficiënt<br><strong x-text="coefficient"></strong></p>
    </div>
</x-widget>
