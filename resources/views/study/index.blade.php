@extends('layouts.app', ['title' => 'Mijn Leerhuis'])

@section('content')
    <x-page-header level="home" eyebrow="Persoonlijk overzicht" title="Mijn Leerhuis">
        <div class="mt-5 flex flex-wrap gap-2">
            <a class="btn btn-secondary" href="{{ route('study.saved') }}">Notities en bladwijzers <span class="badge">{{ $saved }}</span></a>
            <a class="btn btn-ghost" href="{{ route('search.all') }}">Doorzoek de bibliotheek →</a>
        </div>
    </x-page-header>

    <div class="container-page mt-8">
        <h2 class="section-title mt-10">Je cursussen</h2>
        <p class="mt-2 text-sm text-muted">{{ $overview->sum('done') }} van {{ $overview->sum('total') }} modules afgerond · {{ $overview->sum('read') }} {{ $overview->sum('read') === 1 ? 'les' : 'lessen' }} gelezen</p>
        <ul class="mt-5 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($overview as $id => $row)
                <li class="card min-w-0 p-5">
                    <a href="{{ route('domains.show', ['domain' => $id]) }}" class="flex items-center gap-3 font-semibold hover:underline">
                        <x-domain-monogram :domain="$row['domain']" size="xs" />{{ $row['domain']['name'] }}
                    </a>
                    <div class="progress-track mt-4 h-1.5"><div class="progress-bar" style="width: {{ $row['percentage'] }}%"></div></div>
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
