@extends('layouts.app', ['title' => 'Notities en bladwijzers'])

@section('content')
    <x-page-header level="home" eyebrow="Mijn Leerhuis" title="Notities en bladwijzers">
        <form class="mt-5 flex max-w-3xl flex-wrap items-center gap-3" method="get" role="search">
            <div class="min-w-0 flex-1 basis-56">
                <input type="search" class="input" name="q" value="{{ $query }}" aria-label="Doorzoek je notities" placeholder="Zoek in notities, titels en cursussen" maxlength="100">
            </div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="bladwijzers" value="1" @checked($bookmarks)> Alleen bladwijzers</label>
            <button class="btn btn-primary">Zoek</button>
        </form>
    </x-page-header>
    <div class="container-page mt-8">
        <a class="link text-sm" href="{{ route('study.index') }}">← Mijn Leerhuis</a>
        <ul class="mt-5 grid gap-4 md:grid-cols-2">
            @forelse ($notes as $entry)
                <li class="card min-w-0 p-5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <span class="eyebrow">{{ $entry['name'] }}</span>
                        @if ($entry['note']->bookmarked)<span class="badge">Bladwijzer</span>@endif
                    </div>
                    <h2 class="mt-3 font-serif text-xl font-semibold">{{ $entry['lesson']?->title ?? $entry['note']->lesson_slug }}</h2>
                    @if (filled($entry['note']->body))
                        <p class="mt-3 whitespace-pre-wrap text-ink-soft [overflow-wrap:anywhere]">{{ $entry['note']->body }}</p>
                    @endif
                    @if ($entry['url'])
                        <div class="mt-5 flex flex-wrap gap-4 text-sm">
                            <a class="link" href="{{ $entry['url'] }}">Les openen</a>
                            <a class="link" href="{{ $entry['url'] }}#notitie">Bewerken</a>
                        </div>
                    @else
                        <p class="mt-3 text-muted">Deze les is niet meer beschikbaar.</p>
                    @endif
                </li>
            @empty
                <li class="card p-6 text-muted">
                    @if ($query !== '' || $bookmarks)
                        Geen overeenkomsten. <a href="{{ route('study.saved') }}" class="link">Alles tonen</a>
                    @else
                        Open een les en kies onder de titel ‘Notitie en bladwijzer’ om je eerste les te bewaren.
                    @endif
                </li>
            @endforelse
        </ul>
    </div>
@endsection
