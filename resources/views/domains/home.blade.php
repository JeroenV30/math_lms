@extends('layouts.app', ['title' => $page['title'] ?? 'Start'])

@inject('domainService', 'App\Services\DomainService')

@section('content')
    <x-page-header level="map" :domain="null"
                   :eyebrow="$page['eyebrow'] ?? null"
                   :title="$page['title'] ?? 'Wat wil je leren?'"
                   :intro="$steps ? null : ($page['intro'] ?? null)" />

    <div class="container-page mt-10">
        @if ($steps)
            <div class="mb-6 grid gap-5 lg:grid-cols-3">
                <section class="card min-w-0 p-5 sm:p-7 lg:col-span-2" aria-labelledby="plan">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <h2 class="section-title" id="plan">Vandaag leren</h2>
                        <nav class="flex flex-wrap gap-1" aria-label="Beschikbare tijd">
                            @foreach ([15, 30, 60] as $duration)
                                <a class="btn {{ $minutes === $duration ? 'btn-primary' : 'btn-secondary' }}" href="{{ route('home', ['minuten' => $duration]) }}" @if ($minutes === $duration) aria-current="true" @endif>{{ $duration }} min</a>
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

            <a href="{{ route('study.index') }}" class="btn btn-secondary mb-6">Mijn Leerhuis →</a>
        @endif
        @if ($reviews->isNotEmpty())
            <section class="card mb-8 p-5" aria-labelledby="reviews-title">
                <h2 id="reviews-title" class="eyebrow">Vandaag herhalen</h2>
                <p class="mt-1 text-sm text-ink-soft">
                    {{ $reviews->sum() }} {{ $reviews->sum() === 1 ? 'oefening' : 'oefeningen' }} over {{ $reviewTopics }} {{ $reviewTopics === 1 ? 'onderwerp' : 'onderwerpen' }}
                </p>
                <ul class="mt-4 flex flex-wrap gap-2">
                    @foreach ($reviews as $id => $count)
                        @php $reviewDomain = $domains->firstWhere('id', $id); @endphp
                        <li>
                            <a href="{{ route('review.index', ['domain' => $id]) }}" class="btn btn-secondary gap-2">
                                <x-domain-monogram :domain="$reviewDomain" size="xs" />
                                {{ $reviewDomain['name'] }}
                                <span class="badge tabular-nums">{{ $count }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        <ul class="grid gap-4 md:grid-cols-2">
            @foreach ($sections as $section)
                @php
                    $ready = $section['domains']->filter(fn ($d) => $domainService->stage($d) !== 'planned')->count();
                    $total = $section['domains']->count();
                    $nouns = $section['nouns'] ?? ['domein', 'domeinen'];
                @endphp
                <li>
                    <a href="{{ $domainService->sectionUrl($section['id']) }}" class="card group flex h-full flex-col p-6 transition-colors hover:border-line-strong">
                        @if (! empty($section['eyebrow']))
                            <span class="eyebrow">{{ $section['eyebrow'] }}</span>
                        @endif
                        <span class="mt-1 font-serif text-2xl font-semibold text-ink group-hover:underline">{{ $section['name'] }}</span>
                        <span class="mt-3 block flex-1 text-sm leading-relaxed text-ink-soft">{{ $section['intro'] ?? '' }}</span>

                        <span class="mt-5 flex flex-wrap gap-1.5" aria-hidden="true">
                            @foreach ($section['domains'] as $domain)
                                <span title="{{ $domain['name'] }}"><x-domain-monogram :domain="$domain" size="sm" /></span>
                            @endforeach
                        </span>
                        <span class="mt-3 flex items-baseline justify-between gap-3 text-xs text-muted">
                            <span>
                                {{ $total }} {{ $total === 1 ? $nouns[0] : $nouns[1] }}@if ($ready > 0 && $ready < $total), waarvan {{ $ready }} met lessen @endif
                            </span>
                            <span class="font-medium text-ink-soft group-hover:text-ink">Bekijken →</span>
                        </span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
@endsection
