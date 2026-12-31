@extends('layouts.app', ['title' => $page['title'] ?? 'Tijdlijn'])

@inject('markdown', 'App\Services\MarkdownRenderer')

@section('content')
    <x-page-header :title="$page['title'] ?? 'Door de eeuwen'" :intro="$page['intro'] ?? null" />

    <div class="container-page mt-8" data-reference>
        <x-reference-filter label="Zoek een gebeurtenis" jump="Naar tijdvak">
            <select class="input" data-subject aria-label="Toon één domein">
                <option value="">Alle domeinen</option>
                @foreach ($domains as $domain)
                    <option value="{{ $domain['id'] }}">{{ $domain['name'] }}</option>
                @endforeach
                <option value="custom" hidden>Eigen selectie</option>
            </select>
        </x-reference-filter>
        <details class="mt-4" data-choices hidden>
            <summary class="cursor-pointer link">Meerdere domeinen kiezen</summary>
            <div class="mt-3 flex flex-wrap gap-2">
                @foreach ($domains as $domain)
                    <label class="btn btn-secondary cursor-pointer">
                        <input type="checkbox" checked value="{{ $domain['id'] }}">
                        <x-domain-sign :domain="$domain" size="xs" />
                        {{ $domain['name'] }} ({{ $counts[$domain['id']] }})
                    </label>
                @endforeach
            </div>
        </details>

        <div class="mt-10 *:max-w-4xl">
            @if ($periods->isEmpty())
                <p class="text-muted">De tijdlijn wordt nog gevuld.</p>
            @endif

            @foreach ($periods as $period => $events)
                <section data-group class="mt-12 first:mt-0" aria-labelledby="period-{{ $loop->index }}">
                    <h2 id="period-{{ $loop->index }}" class="mb-6 section-title">{{ $period }}</h2>
                    @include('history.events')
                </section>
            @endforeach
        </div>
    </div>
@endsection
