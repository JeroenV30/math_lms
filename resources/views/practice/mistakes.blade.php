@extends('layouts.app', ['title' => 'Fouten oefenen'])

@section('content')
    <x-page-header eyebrow="Gericht oefenen" title="Fouten oefenen" intro="Hier staan vragen die je bij je laatste poging nog niet goed had. Een goed antwoord haalt de vraag uit je lijst. Je toetscijfer blijft staan.">
        @if ($module)
            <p class="mt-4 text-sm">{{ $module->title }} · <a class="link" href="{{ route('practice.mistakes') }}">Alle modules</a></p>
        @endif
        @if ($topics->isNotEmpty() || $topic !== '')
            <form method="get" class="mt-5 flex max-w-xl flex-wrap items-end gap-3">
                @if ($module)<input type="hidden" name="module" value="{{ $module->id }}">@endif
                <label class="min-w-0 flex-1 basis-52 text-sm">Onderwerp
                    <select class="input mt-1" name="onderwerp">
                        <option value="">Alle onderwerpen</option>
                        @foreach ($topics as $key => $count)
                            <option value="{{ $key }}" @selected($key === $topic)>{{ $content->topicLabel($key) }} ({{ $count }})</option>
                        @endforeach
                    </select>
                </label>
                <button class="btn btn-secondary">Filter</button>
            </form>
        @endif
    </x-page-header>
    <div class="container-page mt-8 *:max-w-3xl">
        @if ($total)
            <p class="mb-5 text-sm text-muted">{{ $items->count() }} van {{ $total }} openstaande vragen · nieuwste eerst</p>
        @endif
        <div class="space-y-8">
            @forelse ($items as $item)
                <section>
                    <div class="mb-3 flex flex-wrap items-center justify-between gap-2 text-sm">
                        <span class="text-muted">{{ $item['wrong'] }} keer fout · {{ $item['module']->title }}</span>
                        @if ($item['lesson'])
                            <a class="link" href="{{ route('lesson.show', [$item['module']->slug, $item['lesson']->slug]) }}">Lees terug · {{ $item['lesson']->title }}</a>
                        @endif
                    </div>
                    <details class="mb-3 text-sm text-ink-soft">
                        <summary class="cursor-pointer">Je vorige poging</summary>
                        <p class="mt-2 [overflow-wrap:anywhere]">{{ filled($item['attempt']->answer) ? $item['attempt']->answer : 'Geen antwoord ingevuld.' }}</p>
                        @if ($item['feedback'])<div class="mt-2">{!! $item['feedback'] !!}</div>@endif
                    </details>
                    @if ($item['exercise']->leansOnLesson())
                        <p class="card p-5">{{ $item['exercise']->question }} Open de bijbehorende les voor de gegevens en de oefening.</p>
                    @else
                        @include('exercises.card', ['exercise' => $item['exercise'], 'context' => 'practice', 'retry' => true, 'state' => null])
                    @endif
                </section>
            @empty
                <p class="card p-6">Er staan hier geen vragen meer open. <a class="link" href="{{ route('practice.index') }}">Vrij oefenen</a></p>
            @endforelse
        </div>
        <div class="mt-8 flex flex-wrap gap-3">
            @if ($total)<a class="btn btn-primary" href="{{ request()->fullUrl() }}">Lijst bijwerken</a>@endif
            @if ($page > 1)<a class="btn btn-secondary" href="{{ request()->fullUrlWithQuery(['pagina' => $page - 1]) }}">← Vorige reeks</a>@endif
            @if ($page < $lastPage)<a class="btn btn-secondary" href="{{ request()->fullUrlWithQuery(['pagina' => $page + 1]) }}">Volgende reeks →</a>@endif
            <a class="btn btn-secondary" href="{{ route('study.index') }}">Mijn Leerhuis</a>
        </div>
    </div>
@endsection
