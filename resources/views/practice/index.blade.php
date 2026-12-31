@extends('layouts.app', ['title' => 'Oefenen'])

@section('content')
    <x-page-header title="Oefenen per onderwerp"
                   intro="Kies een onderwerp. Je krijgt eerst de opgaven die nog niet lukten, dan nieuwe, en daarna herhaling." />

    <div class="container-page mt-10" data-reference>
        <a href="{{ route('practice.mistakes') }}" class="btn btn-secondary mb-6">Oefen mijn fouten</a>
        @if ($topics->isEmpty())
            <p class="text-muted">Er zijn nog geen oefeningen beschikbaar.</p>
        @else
            <x-reference-filter label="Zoek een onderwerp" jump="Naar deel" />
            @foreach ($topics as $number => $items)
                <section data-group id="deel-{{ $number }}" class="mt-8">
                    <h2 class="section-title">Deel {{ $parts[$number]['roman'] }} – {{ $parts[$number]['title'] }}</h2>
                    <ul class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($items as $topic)
                            <li data-entry>
                                <a href="{{ route('practice.show', $topic['key']) }}" class="card topic-link">
                                    <x-mastery-bar :label="$topic['label']" :score="$topic['mastery']?->score" />
                                    <span class="text-sm text-muted">{{ $topic['count'] }} opgaven</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endforeach
        @endif
    </div>
@endsection
