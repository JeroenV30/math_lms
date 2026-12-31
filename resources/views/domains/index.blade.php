@extends('layouts.app', ['title' => $section['crumb']])
@inject('domains', 'App\Services\DomainService')

@section('content')
    <section class="map-board" aria-labelledby="map-title">
        <div class="wide-page">
            <div class="map-heading">
                <h1 id="map-title">{{ $section['crumb'] }}</h1>
                <p>Elke kerf is een gebeurtenis, {{ number_format($total, 0, ',', '.') }} in totaal. Een gele draad verbindt vakken die dezelfde denker delen.</p>
            </div>
            <div class="knowledge-map" style="--rows:{{ max(1, count($lanes)) }}" data-map>
                <div class="map-plot" aria-hidden="true">
                    @foreach ($periods as $period)
                        <span class="map-period" style="left:{{ $period['x'] }}%"><span>{{ $period['label'] }}</span></span>
                    @endforeach
                    @foreach ($threads as $thread)
                        <span class="map-thread" style="left:{{ $thread['x'] }}%; --first:{{ min($thread['rows']) }}; --last:{{ max($thread['rows']) }}">
                            @foreach ($thread['rows'] as $row)
                                <i style="--row:{{ $row }}"></i>
                            @endforeach
                            @if ($thread['label'])
                                <b data-align="{{ $thread['align'] }}">{{ $thread['label'] }}</b>
                            @endif
                        </span>
                    @endforeach
                </div>
                @foreach ($lanes as $domain)
                    <a class="map-subject" href="{{ route('domains.show', $domain['id']) }}">{{ $domain['name'] }}</a>
                    <div class="map-lane" aria-hidden="true" data-timeline="{{ route('history.index', ['domain' => $domain['id']]) }}">
                        @foreach ($events[$domain['id']] as $event)
                            <i style="left:{{ $event['x'] }}%" data-id="{{ $event['id'] }}" data-label="{{ $event['year'] }} — {{ $event['title'] }}"></i>
                        @endforeach
                    </div>
                @endforeach
                <a class="map-tip" hidden></a>
            </div>
            <p class="map-caption">De tijdschaal verschilt per periode. <a href="{{ route('history.all') }}">Bekijk de volledige tijdlijn</a></p>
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
                            <span>Oudste kerf — {{ $oldest['title'] }}</span>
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
