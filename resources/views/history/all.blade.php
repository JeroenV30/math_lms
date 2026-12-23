@extends('layouts.app', ['title' => $page['title'] ?? 'Tijdlijn'])

@inject('markdown', 'App\Services\MarkdownRenderer')

@section('content')
    <x-page-header eyebrow="Tijdlijn van alle domeinen" :title="$page['title'] ?? 'Door de eeuwen'" :intro="$page['intro'] ?? null" eyebrow-class="text-history" />

    {{-- Filter per domein: een uitgezet domein verdwijnt van de tijdlijn, een tijdvak zonder zichtbare gebeurtenissen ook. --}}
    <div class="container-page mt-8" x-data="{ hidden: [], shows(id) { return ! this.hidden.includes(id) }, toggle(id) { this.hidden = this.shows(id) ? [...this.hidden, id] : this.hidden.filter(h => h !== id) } }">
        <div class="flex flex-wrap gap-2" role="group" aria-label="Domeinen tonen of verbergen">
            @foreach ($domains as $domain)
                <button type="button" class="btn btn-secondary gap-2" @click="toggle(@js($domain['id']))"
                        :class="shows(@js($domain['id'])) ? '' : 'opacity-50'" :aria-pressed="shows(@js($domain['id']))">
                    <x-domain-monogram :domain="$domain" size="xs" />
                    {{ $domain['name'] }}
                    <span class="badge tabular-nums">{{ $counts[$domain['id']] }}</span>
                </button>
            @endforeach
        </div>

        @if ($domains->isNotEmpty())
            <div class="mt-4 flex flex-wrap items-center gap-2" x-cloak x-show="hidden.length">
                <span role="status" class="text-muted" x-show="hidden.length === {{ $domains->count() }}">Je hebt alle domeinen verborgen.</span>
                <button type="button" class="btn btn-secondary" @click="hidden = []">Alle domeinen tonen</button>
            </div>
        @endif

        <div class="mt-10 *:max-w-4xl">
            @if ($periods->isEmpty())
                <p class="text-muted">De tijdlijn wordt nog gevuld.</p>
            @endif

            @foreach ($periods as $period => $events)
                <section class="mt-12 first:mt-0" aria-labelledby="period-{{ $loop->index }}"
                         x-show="@js($events->flatMap(fn ($e) => array_column($e['domains'], 'id'))->unique()->values()).some(id => shows(id))">
                    <h2 id="period-{{ $loop->index }}" class="mb-6 font-sans text-xs font-semibold tracking-[0.16em] text-history uppercase">{{ $period }}</h2>
                    @include('history.events')
                </section>
            @endforeach
        </div>
    </div>
@endsection
