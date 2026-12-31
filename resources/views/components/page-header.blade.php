@props([
    'title',
    'spacious' => false,
    'intro' => null,
    // Tussenliggende niveaus onder het domein: [['label' => …, 'url' => … of null], …].
    'crumbs' => [],
    // 'page': sectie (Kaart van kennis of Toepassingen) › domein › crumbs; 'domain': alleen de sectie;
    // 'home': alleen Start (toepassingen, instellingen).
    'level' => 'page',
    // false: het actieve domein (DomainService::active()); null: neutraal; array: dit domein.
    'domain' => false,
])

@php
    $domains = app(\App\Services\DomainService::class);
    $domain = $domain === false ? $domains->active() : $domain;

    // Het kruimelpad begint bij het overzicht van de sectie: de kaart van kennis of de toepassingen.
    $section = $domain ? $domains->sectionOf($domain) : 'kennis';
    $root = ['label' => $domains->sectionLabel($section), 'url' => $domains->sectionUrl($section)];

    $trail = match ($level) {
        'home' => [['label' => 'Start', 'url' => route('home')]],
        'domain' => [$root],
        default => [
            $root,
            ...($domain ? [['label' => $domain['name'], 'url' => $domains->url($domain)]] : []),
            ...$crumbs,
        ],
    };
@endphp

<div {{ $attributes->class(['page-heading', 'page-heading-roomy' => $spacious]) }}>
    <div class="container-page">
        @if ($trail || isset($meta))
            <div class="mb-2 flex flex-wrap items-baseline justify-between gap-x-6 gap-y-1 text-sm text-muted">
                <nav aria-label="Kruimelpad">
                    <ol class="flex flex-wrap items-baseline gap-x-1.5">
                        @foreach ($trail as $crumb)
                            <li class="flex items-baseline gap-x-1.5">
                                @unless ($loop->first)<span class="text-muted" aria-hidden="true">/</span>@endunless
                                @if (! empty($crumb['url']))
                                    <a href="{{ $crumb['url'] }}" class="hover:text-ink">{{ $crumb['label'] }}</a>
                                @else
                                    <span>{{ $crumb['label'] }}</span>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                </nav>
                {{ $meta ?? '' }}
            </div>
        @endif

        <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="flex min-w-0 items-start gap-5">
                {{ $leading ?? '' }}
                <div class="min-w-0 max-w-3xl">
                    <h1 class="page-title">{{ $title }}</h1>
                    @if ($intro)
                        <p class="mt-3 max-w-2xl font-serif text-lg text-ink-soft">{{ $intro }}</p>
                    @endif
                    {{ $slot }}
                </div>
            </div>
            @isset($actions)
                <div class="flex min-w-0 flex-wrap gap-2">{{ $actions }}</div>
            @endisset
            @isset($aside)
                <div class="hidden shrink-0 lg:block">{{ $aside }}</div>
            @endisset
        </div>
    </div>
</div>
