<x-widget title="Koolstof in hout en lucht" component="woodCarbon">
    <svg x-id="['hatch']" :view-box.camel="'0 0 344 200'" class="w-full" font-size="16" fill="#334155" role="img"
         :aria-label="format(dryMass) + ' droog hout bevat evenveel koolstof als ' + format(carbonDioxide) + ' CO₂.'">
        <defs>
            <pattern :id="$id('hatch')" width="7" height="7" patternUnits="userSpaceOnUse" patternTransform="rotate(35)">
                <rect width="7" height="7" fill="#134e4a"/>
                <rect width="2" height="7" fill="#50a99c"/>
            </pattern>
        </defs>
        <path d="M20 30V158 M80 30V158 M140 30V158 M200 30V158 M260 30V158 M320 30V158" fill="none" stroke="#cbd5e1"/>
        <g text-anchor="middle" font-size="15">
            <text x="20" y="176">0</text><text x="80" y="176">25</text>
            <text x="140" y="176">50</text><text x="200" y="176">75</text>
            <text x="260" y="176">100</text><text x="320" y="176">125</text>
        </g>
        <text x="170" y="197" text-anchor="middle">Massa (kg)</text>
        <text x="20" y="20">Droog hout</text>
        <text x="320" y="20" text-anchor="end" x-text="format(dryMass)"></text>
        <rect x="20" y="35" height="29" :width="width(dryMass)" fill="#dcb283"/>
        <rect x="20" y="35" height="29" :width="width(carbon)" :fill="'url(#' + $id('hatch') + ')'"/>
        <rect x="20" y="87" width="300" height="26" fill="white"/>
        <text x="20" y="106">Koolstofdioxide</text>
        <text x="320" y="106" text-anchor="end" x-text="format(carbonDioxide)"></text>
        <rect x="20" y="122" height="29" :width="width(carbonDioxide)" fill="#a9c5eb"/>
        <rect x="20" y="122" height="29" :width="width(carbon)" :fill="'url(#' + $id('hatch') + ')'"/>
    </svg>
    <p class="mt-4 rounded-lg bg-mist p-3 text-center text-sm text-teal-900" aria-live="polite">
        Gearceerd in beide balken<br><strong x-text="format(carbon) + ' koolstof'"></strong>
    </p>
    <div class="mt-4 space-y-3 text-sm">
        <label class="block">Droge houtmassa <strong x-text="format(dryMass)"></strong>
            <input type="range" min="6" max="60" step="6" x-model.number="dryMass" aria-label="Droge houtmassa in kilogram" class="mt-2 block w-full">
        </label>
        <label class="block">Koolstof in droog hout <strong x-text="share + '%'"></strong>
            <input type="range" min="40" max="55" step="5" x-model.number="share" aria-label="Massapercentage koolstof in droog hout" class="mt-2 block w-full">
        </label>
    </div>
</x-widget>
