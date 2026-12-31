@extends('layouts.app', ['title' => $section['crumb']])
@inject('domains', 'App\Services\DomainService')

@section('content')
    <section class="map-board" aria-labelledby="map-title">
        <div class="wide-page">
            <div class="map-heading">
                <h1 id="map-title">{{ $section['crumb'] }}</h1>
                <div>
                    <p>De kerven tonen {{ number_format($total, 0, ',', '.') }} gebeurtenissen. Sommige komen bij meerdere vakken terug. Een gele draad verbindt vakken die een denker delen.</p>
                    <form class="map-controls" data-map-controls hidden>
                        <label>Periode
                            <select name="periode" autocomplete="off">
                                <option value="">Alle perioden</option>
                                @foreach ($periods as $i => $period)
                                    <option value="{{ $i }}">{{ $period['title'] }}</option>
                                @endforeach
                            </select>
                        </label>
                        <label>Denker
                            <select name="denker" autocomplete="off">
                                <option value="">Volg een denker</option>
                                @foreach ($threads as $id => $thread)
                                    <option value="{{ $id }}">{{ $thread['name'] }} ({{ count($thread['subjects']) }} vakken)</option>
                                @endforeach
                            </select>
                        </label>
                    </form>
                </div>
            </div>
            <div class="knowledge-map" style="--height:{{ $height }}" data-map>
                <div class="map-plot" aria-hidden="true">
                    @foreach ($periods as $i => $period)
                        <span class="map-period" style="--x:{{ $period['x'] }}" data-period="{{ $i }}"><span><b>{{ $period['label'] }}</b>{{ $period['start'] ?: "\u{00a0}" }}</span></span>
                        @foreach ($period['ticks'] as $tick)
                            <span class="map-tick" style="--x:{{ $tick['x'] }}" data-period="{{ $i }}" hidden><span>{{ $tick['label'] }}</span></span>
                        @endforeach
                    @endforeach
                    @foreach ($threads as $id => $thread)
                        <span class="map-thread" data-person="{{ $id }}" style="--x:{{ $thread['x'] }}; --first:{{ min($thread['rows']) }}; --last:{{ max($thread['rows']) }}">
                            @foreach ($thread['rows'] as $at)
                                <i style="--at:{{ $at }}"></i>
                            @endforeach
                            @if ($thread['label'])
                                <b data-align="{{ $thread['align'] }}">{{ $thread['label'] }}</b>
                            @endif
                        </span>
                    @endforeach
                </div>
                @foreach ($lanes as $domain)
                    <div class="map-row" style="--at:{{ $domain['at'] }}; --ink:{{ $domain['ink'] }}" data-subject="{{ $domain['id'] }}">
                        <a class="map-subject" href="{{ route('domains.show', $domain['id']) }}">{{ $domain['name'] }}</a>
                        <div class="map-lane" aria-hidden="true">
                            @foreach ($events[$domain['id']] as $event)<i style="--x:{{ $event['x'] }}"></i>@endforeach
                        </div>
                    </div>
                @endforeach
                <span class="map-tip" aria-hidden="true" hidden></span>
            </div>
            <section class="map-panel" data-map-panel aria-label="Toelichting bij de kaart" hidden>
                <div class="map-panel-text">
                    <h2></h2>
                    <p data-body></p>
                    <p data-links></p>
                </div>
                <div class="map-panel-actions">
                    <span data-count></span>
                    <button type="button" data-step="-1">Vorige</button>
                    <button type="button" data-step="1">Volgende</button>
                    <button type="button" data-close>Sluiten</button>
                </div>
            </section>
            <script type="application/json" data-map-data>@json($mapData)</script>
            <p class="map-caption">De tijdschaal verschilt per periode. Een draad staat bij de tijd waarin de denker leefde. <a href="{{ route('history.all') }}">Bekijk de volledige tijdlijn</a></p>
        </div>
    </section>

    <div class="wide-page map-families">
        @foreach ($families as $family)
            <section style="--vak:{{ $family['color'] }};{{ \App\Services\ContrastColor::variables($family['color']) }}">
                <h2 class="domain-ink">{{ $family['name'] }}</h2>
                @foreach ($lanes->where('family', $family['id']) as $domain)
                    @php
                        $progress = $overview->get($domain['id']);
                        $oldest = $events[$domain['id']][0] ?? null;
                    @endphp
                    <a class="map-tile" href="{{ route('domains.show', $domain['id']) }}">
                        <x-domain-sign :domain="$domain" size="tile" inherit />
                        <strong>{{ $domain['name'] }}</strong>
                        @if ($oldest)
                            <span>Oudste kerf: {{ $oldest['title'] }}</span>
                        @endif
                        @unless ($domains->isAvailable($domain))
                            <span>{{ mb_strtolower($domains->stageLabel($domain)) }}</span>
                            @if ($label = $domains->progressLabel($domain))
                                <span>{{ $label }} beschikbaar</span>
                            @endif
                        @endunless
                        @if (($progress['read'] ?? 0) || ($progress['passed'] ?? 0))
                            <span>{{ $progress['read'] }} van {{ $progress['lessons'] }} lessen gelezen</span>
                        @endif
                    </a>
                @endforeach
            </section>
        @endforeach
    </div>
@endsection
