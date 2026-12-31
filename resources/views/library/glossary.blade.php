@extends('layouts.app', ['title' => 'Woordenlijst'])

@inject('markdown', 'App\Services\MarkdownRenderer')

@section('content')
    <x-page-header title="Begrippen"
                   intro="Alle kernbegrippen uit de modules, met de plek waar ze worden uitgelegd." />

    <div class="container-page mt-10 pb-6 *:max-w-4xl" data-reference>
        <x-reference-filter label="Zoek een begrip" jump="Naar letter" />
        @if ($groups->isEmpty())
            <p class="text-muted">Nog geen begrippen.</p>
        @endif

        @foreach ($groups as $letter => $entries)
            <section data-group id="letter-{{ $letter }}" class="mt-12 scroll-mt-24">
                <h2 class="border-b border-line pb-2 font-serif text-2xl font-semibold text-ink">{{ $letter }}</h2>
                <dl class="divide-y divide-line">
                    @foreach ($entries as $entry)
                        <div data-entry id="{{ \Illuminate\Support\Str::slug($entry['term']) }}" class="grid scroll-mt-24 gap-1 py-4 sm:grid-cols-[14rem_minmax(0,1fr)] sm:gap-6">
                            <dt class="font-semibold text-ink">{!! $markdown->inline($entry['term']) !!}</dt>
                            <dd>
                                <p class="font-serif text-ink-soft">{!! $markdown->inline($entry['definition']) !!}</p>
                                <a href="{{ route('module.show', $entry['module']->slug) }}" class="mt-1 inline-block text-xs text-muted hover:text-accent">Module {{ $entry['module']->id }} – {{ $entry['module']->title }}</a>
                            </dd>
                        </div>
                    @endforeach
                </dl>
            </section>
        @endforeach
    </div>
@endsection
