@extends('layouts.app', ['title' => $page['title'] ?? 'Start'])

@inject('domainService', 'App\Services\DomainService')

@section('content')
    <div class="home-board">
        <div class="container-page">
            <h1>{{ $page['title'] }}</h1>
            @if ($steps)
                <div class="home-plan">
                    <section aria-labelledby="plan">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <h2 id="plan">Vandaag leren</h2>
                            <nav class="flex flex-wrap gap-1" aria-label="Beschikbare tijd">
                                @foreach ([15, 30, 60] as $duration)
                                    <a href="{{ route('home', ['minuten' => $duration]) }}" @if ($minutes === $duration) aria-current="true" @endif>{{ $duration }} min</a>
                                @endforeach
                            </nav>
                        </div>
                        <ol class="mt-5">
                            @foreach ($steps as $step)
                                <li>
                                    <a href="{{ $step['url'] }}" class="study-step">
                                        <span>{{ $step['label'] }}</span>
                                        <span class="shrink-0 text-sm">{{ $step['minutes'] }} min</span>
                                    </a>
                                </li>
                            @endforeach
                        </ol>
                        @if ($reviews->isNotEmpty())
                            <details class="mt-5">
                                <summary class="cursor-pointer">Vandaag herhalen ({{ $reviews->sum() }}) — toon alles</summary>
                                <div class="mt-3 rounded-md bg-paper p-4 text-ink">
                                    <p class="mt-1 text-sm text-ink-soft">
                                        {{ $reviews->sum() }} {{ $reviews->sum() === 1 ? 'oefening' : 'oefeningen' }} over {{ $reviewTopics }} {{ $reviewTopics === 1 ? 'onderwerp' : 'onderwerpen' }}
                                    </p>
                                    <ul class="mt-4 flex flex-wrap gap-2">
                                        @foreach ($reviews as $id => $count)
                                            @php $reviewDomain = $domains->firstWhere('id', $id); @endphp
                                            <li>
                                                <a href="{{ route('review.index', ['domain' => $id]) }}" class="btn btn-secondary gap-2">
                                                    <x-domain-sign :domain="$reviewDomain" size="xs" />
                                                    {{ $reviewDomain['name'] }}
                                                    <span class="badge tabular-nums">{{ $count }}</span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </details>
                        @endif
                    </section>
                    <section class="week-goal">
                        <h2>Deze week</h2>
                        <p class="mt-3 font-serif text-4xl font-semibold tabular-nums">{{ $thisWeek }}@if ($goal)<span class="text-muted"> / {{ $goal }}</span>@endif</p>
                        <p class="mt-2 text-sm">Nieuwe lessen afgerond sinds maandag</p>
                        @if ($goal)
                            <div class="progress-track mt-4 h-2"><div class="progress-bar" style="width: {{ min(100, 100 * $thisWeek / $goal) }}%"></div></div>
                            @if ($thisWeek >= $goal)<p class="mt-2 text-sm font-semibold">Weekdoel bereikt</p>@endif
                        @endif
                        <a href="{{ route('settings.edit') }}#weekly_goal" class="mt-4 inline-block text-sm underline underline-offset-4">Weekdoel {{ $goal ? 'wijzigen' : 'instellen' }}</a>
                    </section>
                </div>
            @else
                <p class="mt-5 max-w-2xl font-serif text-xl">{{ $page['intro'] }}</p>
            @endif
        </div>
    </div>
    <div class="container-page mt-10">
        <ul class="home-doors">
            @foreach ($sections as $section)
                @php
                    $ready = $section['domains']->filter(fn ($d) => $domainService->stage($d) !== 'planned')->count();
                    $total = $section['domains']->count();
                    $nouns = $section['nouns'] ?? ['domein', 'domeinen'];
                @endphp
                <li>
                    <a href="{{ $domainService->sectionUrl($section['id']) }}" class="home-door group">
                        <span class="font-title text-2xl font-semibold group-hover:underline">{{ $section['name'] }}</span>
                        <span class="mt-3 block max-w-lg flex-1 leading-relaxed">{{ $section['summary'] ?? $section['intro'] ?? '' }}</span>

                        <span class="mt-5 flex flex-wrap gap-1.5" aria-hidden="true">
                            @foreach ($section['domains'] as $domain)
                                <span title="{{ $domain['name'] }}"><x-domain-sign :domain="$domain" size="md" inherit /></span>
                            @endforeach
                        </span>
                        <span class="mt-4 text-sm font-semibold">
                            <span>
                                {{ $total }} {{ $total === 1 ? $nouns[0] : $nouns[1] }}@if ($ready > 0 && $ready < $total), waarvan {{ $ready }} met lessen @endif
                            </span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
@endsection
