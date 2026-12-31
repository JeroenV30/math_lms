@extends('layouts.app', ['title' => 'Widgetgalerij'])

@php
    // Voorbeeld-directieven; zie docs/CONTENT_GUIDE.md §6 voor alle parameters.
    $examples = [
        'tally' => ['value' => 13],
        'number-line' => ['min' => -10, 'max' => 10, 'value' => -3],
        'place-value' => ['value' => 4372],
        'babylonian' => ['value' => 3725],
        'roman' => ['value' => 1994],
        'column-arithmetic' => ['a' => 503, 'b' => 278, 'op' => '-'],
        'area-model' => ['a' => 37, 'b' => 14],
        'egyptian-multiplication' => ['a' => 13, 'b' => 24],
        'sharing' => ['total' => 17, 'groups' => 5],
        'sieve' => ['max' => 100],
        'unit-ladder' => ['quantity' => 'length'],
        'fraction' => ['numerator' => 3, 'denominator' => 4, 'compare' => '6/8'],
        'percent-grid' => ['value' => 35],
        'ratio-table' => ['a' => 3, 'b' => 12, 'labelA' => 'broden', 'labelB' => 'prijs (€)'],
        'angle' => ['value' => 60],
        'shape-area' => ['shape' => 'triangle'],
        'pythagoras' => ['a' => 3, 'b' => 4],
        'right-triangle' => ['angle' => 30, 'hypotenuse' => 10],
        'boxplot' => ['values' => '2; 4; 4; 4; 5; 5; 7; 9'],
        'unit-circle' => ['angle' => 30],
        'moon-phases' => ['angle' => 60],
        'position-control' => [],
        'cart-collision' => [],
        'ph-comparison' => [],
        'resistor-network' => [],
        'standing-wave' => [],
        'light-clock' => [],
        'seafloor' => [],
        'orbit-sectors' => [],
        'stellar-radius' => [],
        'sample-count' => ['chance' => 0.25],
        'genotype-frequency' => [],
        'thermostat' => [],
        'wood-carbon' => [],
        'group-rates' => ['a' => 286, 'b' => 14, 'na' => 40046, 'nb' => 26107],
        'species-diversity' => [],
        'lorenz-curve' => [],
        'district-seats' => [],
        'group-composition' => ['low' => 10, 'high' => 30, 'reference' => 25],
        'market-shift' => ['intercept' => 140, 'slope' => 10],
        'response-bounds' => ['total' => 100, 'returned' => 60, 'yes' => 42],
        'sound-pairs' => ['words' => 'kat k ɑ t|kop k ɔ p|lat l ɑ t|los l ɔ s|kap k ɑ p|lot l ɔ t|kas k ɑ s|pot p ɔ t'],
        'revision' => ['text' => 'In verband met de vervanging van de verlichting zal de studiezaal op donderdag vanaf 15.00 uur niet meer voor bezoekers toegankelijk zijn. Er bestaat de mogelijkheid om tot 18.00 uur gebruik te maken van de bovenzaal.'],
        'binary-entropy' => [],
        'inference-table' => [],
        'rule-test' => ['solution' => 'Elk volgend getal moet groter zijn dan het vorige. Hoe groot de stappen zijn, maakt niet uit.'],
        'distribution' => ['equal' => 6, 'first' => 2, 'second' => 10],
        'causal-routes' => [],
        'heat-engine' => [],
        'byte-view' => [],
        'search-steps' => [],
        'pulse-groups' => [],
        'voice-entries' => [],
        'swing-timing' => [],
        'stage-view' => [],
        'city-block' => [],
        'reading-order' => ['events' => 'Om acht uur stopt Inez het juryrapport in een blauwe map.|Om negen uur neemt Ravi de blauwe map mee naar de drukker.|Om tien uur zoekt de jury vergeefs naar het rapport.|Om elf uur belt de drukker over een vel dat niet bij de drukproeven hoort.', 'order' => '3;1;4;2'],
        'full-adder' => [],
        'threshold-table' => ['scores' => '92;83;76;64;55;42;35;12', 'labels' => '1;1;0;1;0;1;0;0'],
        'supply-gap' => ['demand' => 6, 'wind' => 4, 'hours' => 2, 'store' => '0;2.5;0', 'limits' => '0;2;3'],
        'tape-steps' => [],
        'distance-scale' => ['d' => '0.5;1;2', 'v' => '-100;200;450'],
        'seismic-map' => ['a' => '0;0;10', 'b' => '80;0;10', 'c' => '40;70;8', 'factor' => 5],
        'climate-window' => ['first' => 1961, 'values' => '0;0;-0.1;0.1;0;-0.2;0;0.1;0;0.1;0.2;0.1;0.3;0.4;0.2;0.3;0.1;0.2;0.3;0.4;0.3;0.4;0.5;0.3;0.2;0.1;0.4;0.6;0.5;0.6;0.4;0.6;0.5;0.6;0.7;0.8;0.9;0.7;0.8;1'],
        'ionisation' => ['pairs' => 'Li,5.39,Na,5.14;Be,9.32,Mg,7.65;B,8.30,Al,5.99;C,11.26,Si,8.15;N,14.53,P,10.49;O,13.62,S,10.36;F,17.42,Cl,12.97;Ne,21.56,Ar,15.76'],
        'rate-comparison' => ['times' => '0;1;2;4;8', 'a' => '10;14;18;24;28', 'b' => '0;6;12;20;25', 'quantity' => 'Hoeveelheid', 'unit' => 'µmol', 'timeunit' => 'min'],
        'stats' => ['values' => '4; 6; 6; 7; 9; 30'],
        'powers' => ['base' => 2, 'max' => 10],
        'normal-distribution' => ['mu' => 100, 'sigma' => 15, 'lower' => 85, 'upper' => 115],
        'regression' => ['points' => '(1;2) (2;3) (3;5) (4;4) (5;7) (6;8)'],
        'sampling' => ['n' => 10],
        'dice' => ['dice' => 2],
        'coordinate-grid' => ['size' => 6, 'points' => '(2;3) (-4;1)'],
        'function-plot' => ['fn' => 'a*x^2 + b*x + c', 'a' => 1, 'b' => -2, 'c' => -3, 'roots' => 'true', 'title' => 'Parabolen'],
        'function-plot ' => ['fn' => 'x^2', 'xmin' => -1, 'xmax' => 4, 'ymin' => -1, 'ymax' => 10, 'tangent' => 'true', 'x0' => 1, 'title' => 'Raaklijn en helling'],
        'function-plot  ' => ['fn' => 'x^2', 'xmin' => -1, 'xmax' => 4, 'ymin' => -1, 'ymax' => 10, 'area' => 'true', 'lower' => 0, 'upper' => 2, 'title' => 'Oppervlakte onder de grafiek'],
    ];
@endphp

@section('content')
    <div class="container-page max-w-3xl pt-12">
        <p class="section-label">Voor contentschrijvers</p>
        <h1 class="page-title mt-2">Widgetgalerij</h1>
        <p class="mt-3 font-serif text-lg text-muted">Alle interactieve visualisaties met een voorbeelddirectief. Alleen zichtbaar in de lokale omgeving.</p>

        @foreach ($examples as $name => $params)
            <section class="mt-12" id="{{ trim($name) }}">
                @php
                    $args = collect($params)->map(fn ($v, $k) => ' '.$k.'='.(str_contains((string) $v, ' ') ? '"'.$v.'"' : $v))->implode('');
                    $name = trim($name);
                    $directive = '{'.'{ widget: '.$name.$args.' }'.'}';
                @endphp
                <code class="rounded bg-mist px-2 py-1 text-sm text-ink [overflow-wrap:anywhere]">{{ $directive }}</code>
                @include('widgets.'.$name, ['params' => $params])
            </section>
        @endforeach
    </div>
@endsection
