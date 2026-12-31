@extends('layouts.app', ['title' => $query !== '' ? 'Zoeken: '.$query : 'Zoeken'])

@section('content')
    <x-page-header :eyebrow="$page['eyebrow']" :title="$page['title']">
        <form action="{{ $action }}" method="get" class="mt-5 grid max-w-2xl gap-3 sm:grid-cols-2" role="search" aria-label="Zoekresultaten filteren">
            <div class="flex min-w-0 gap-2 sm:col-span-2">
            <label for="q" class="sr-only">Zoekterm</label>
            <input id="q" type="search" name="q" value="{{ $query }}" class="input min-w-0 text-lg" placeholder="{{ $page['placeholder'] }}" maxlength="120" @if ($query === '') autofocus @endif>
            <button class="btn btn-primary">Zoek</button>
            </div>
            @isset($domains)
                <select class="input min-w-0" name="domein" aria-label="Domein">
                    <option value="">Alle domeinen</option>
                    @foreach ($domains as $id => $domain)
                        <option value="{{ $id }}" @selected($selected === $id)>{{ $domain['name'] }}</option>
                    @endforeach
                </select>
            @endisset
            <select class="input min-w-0" name="type" aria-label="Soort resultaat">
                <option value="">Alle soorten</option>
                @foreach ($types as $key => $label)
                    <option value="{{ $key }}" @selected($type === $key)>{{ $label }}</option>
                @endforeach
            </select>
            @if ($type || $selected)
                <a class="link text-sm" href="{{ $action }}?q={{ urlencode($query) }}">Filters wissen</a>
            @endif
        </form>
    </x-page-header>

    <div class="container-page mt-10 *:max-w-3xl">
        @if ($query !== '')
            <p class="text-sm text-muted [overflow-wrap:anywhere]">{{ $results->total() }} {{ $results->total() === 1 ? 'resultaat' : 'resultaten' }} voor „{{ $query }}”</p>
            <ul class="mt-4 divide-y divide-line">
                @forelse ($results as $result)
                    <li class="py-4">
                        <a href="{{ $result['url'] }}" class="group block">
                            <span class="flex flex-wrap items-center gap-2">
                                @isset($domains)
                                    <x-domain-monogram :domain="$domains[$result['domain']]" size="xs" />
                                    <span class="text-xs text-muted">{{ $domains[$result['domain']]['name'] }}</span>
                                @endisset
                                <span class="badge">{{ $result['type'] }}</span>
                            </span>
                            <span class="mt-1.5 block font-serif text-lg text-ink group-hover:text-accent [overflow-wrap:anywhere]">{{ $result['title'] }}</span>
                            @if ($result['excerpt'])
                                <span class="mt-1 block overflow-x-auto text-sm leading-relaxed text-muted [overflow-wrap:anywhere]">{!! preg_replace('/\$([^$\n]+)\$/u', '<span class="math math-inline">$1</span>', e($result['excerpt'])) !!}</span>
                            @endif
                        </a>
                    </li>
                @empty
                    <li class="py-6 text-muted">Niets gevonden. Probeer een ander woord.</li>
                @endforelse
            </ul>
            @if ($results->hasPages())
                <nav aria-label="Zoekresultaten" class="mt-6 flex flex-wrap items-center gap-3">
                    @if ($results->previousPageUrl())<a rel="prev" class="btn btn-secondary" href="{{ $results->previousPageUrl() }}">← Vorige</a>@endif
                    <span class="text-sm text-muted">Pagina {{ $results->currentPage() }} van {{ $results->lastPage() }}</span>
                    @if ($results->nextPageUrl())<a rel="next" class="btn btn-secondary" href="{{ $results->nextPageUrl() }}">Volgende →</a>@endif
                </nav>
            @endif
        @endif
    </div>
@endsection
