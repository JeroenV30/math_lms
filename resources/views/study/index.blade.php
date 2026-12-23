@extends('layouts.app', ['title' => 'Mijn Leerhuis'])

@section('content')
    <x-page-header level="home" eyebrow="Persoonlijk overzicht" title="Mijn Leerhuis">
        <div class="mt-5 flex flex-wrap gap-2">
            <a class="btn btn-secondary" href="{{ route('study.saved') }}">Notities en bladwijzers <span class="badge">{{ $saved }}</span></a>
            <a class="btn btn-ghost" href="{{ route('search.all') }}">Doorzoek de bibliotheek →</a>
        </div>
    </x-page-header>

    <div class="container-page mt-8">
        <div class="grid gap-5 lg:grid-cols-3">
            <section class="card min-w-0 p-5 sm:p-7 lg:col-span-2" aria-labelledby="plan">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="section-title" id="plan">Vandaag leren</h2>
                    <nav class="flex flex-wrap gap-1" aria-label="Beschikbare tijd">
                        @foreach ([15, 30, 60] as $duration)
                            <a class="btn {{ $minutes === $duration ? 'btn-primary' : 'btn-secondary' }}" href="{{ route('study.index', ['minuten' => $duration]) }}" @if ($minutes === $duration) aria-current="true" @endif>{{ $duration }} min</a>
                        @endforeach
                    </nav>
                </div>
                <ol class="mt-5 divide-y divide-line border-t border-line">
                    @foreach ($steps as $step)
                        <li><a href="{{ $step['url'] }}" class="flex items-center justify-between gap-3 py-4 hover:text-accent">
                            <span class="font-medium">{{ $step['label'] }}</span>
                            <span class="shrink-0 text-sm text-muted">{{ $step['minutes'] }} min →</span>
                        </a></li>
                    @endforeach
                </ol>
                <p class="text-sm text-muted">De tijden zijn een richtlijn. Je programma verandert mee met je laatste pogingen.</p>
            </section>
            <section class="card min-w-0 p-5 sm:p-7">
                <p class="eyebrow">Deze week</p>
                <p class="mt-3 font-serif text-4xl font-semibold tabular-nums">{{ $thisWeek }}@if ($goal)<span class="text-muted"> / {{ $goal }}</span>@endif</p>
                <p class="mt-2 text-sm text-muted">Nieuwe lessen afgerond sinds maandag</p>
                @if ($goal)
                    <div class="progress-track mt-4 h-2"><div class="progress-bar" style="width: {{ min(100, 100 * $thisWeek / $goal) }}%"></div></div>
                    @if ($thisWeek >= $goal)<p class="mt-2 text-sm text-success">Weekdoel bereikt</p>@endif
                @endif
                <a href="{{ route('settings.edit') }}#weekly_goal" class="link mt-4 inline-block text-sm">Weekdoel {{ $goal ? 'wijzigen' : 'instellen' }}</a>
            </section>
        </div>

        <h2 class="section-title mt-10">Je cursussen</h2>
        <p class="mt-2 text-sm text-muted">{{ $overview->sum('done') }} van {{ $overview->sum('total') }} modules afgerond · {{ $overview->sum('read') }} {{ $overview->sum('read') === 1 ? 'les' : 'lessen' }} gelezen</p>
        <ul class="mt-5 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($overview as $id => $row)
                <li class="card min-w-0 p-5">
                    <a href="{{ route('domains.show', ['domain' => $id]) }}" class="flex items-center gap-3 font-semibold hover:underline">
                        <x-domain-monogram :domain="$row['domain']" size="xs" />{{ $row['domain']['name'] }}
                    </a>
                    <div class="progress-track mt-4 h-1.5"><div class="progress-bar" style="width: {{ 100 * $row['done'] / max(1, $row['total']) }}%"></div></div>
                    <a class="mt-2 block text-sm text-muted hover:underline" href="{{ route('progress.index', ['domain' => $id]) }}">{{ $row['done'] }} van {{ $row['total'] }} {{ $row['total'] === 1 ? 'module' : 'modules' }} · {{ $row['read'] }} {{ $row['read'] === 1 ? 'les' : 'lessen' }} gelezen</a>
                    @if (isset($mistakes[$id]) || isset($reviews[$id]))
                        <div class="mt-4 flex flex-wrap gap-2 text-sm">
                            @isset($mistakes[$id])<a class="btn btn-secondary" href="{{ route('practice.mistakes', ['domain' => $id]) }}">Fouten oefenen ({{ $mistakes[$id] }})</a>@endisset
                            @isset($reviews[$id])<a class="btn btn-secondary" href="{{ route('review.index', ['domain' => $id]) }}">Herhalen ({{ $reviews[$id] }})</a>@endisset
                        </div>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
@endsection
