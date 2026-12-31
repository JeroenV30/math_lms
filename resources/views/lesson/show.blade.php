@extends('layouts.app', ['title' => $lesson->title.' · Module '.$module->id])

@inject('markdown', 'App\Services\MarkdownRenderer')

@section('content')
    <div data-lesson="{{ $lesson->slug }}" data-visit-seconds="{{ config('course.lesson_visit_seconds') }}"
         data-visit="{{ route('lesson.visit', [$module->slug, $lesson->slug]) }}"
         class="container-page grid gap-10 pt-8 lg:grid-cols-[15rem_minmax(0,1fr)] xl:grid-cols-[15rem_minmax(0,1fr)_13rem]">
        {{-- Moduleschema --}}
        <aside class="order-2 lg:order-none">
            <div class="lg:sticky lg:top-24">
                <a href="{{ route('module.show', $module->slug) }}" class="block">
                    <p class="eyebrow">Module {{ $module->id }}</p>
                    <p class="mt-1 font-serif text-lg leading-snug font-semibold text-ink hover:text-accent">{{ $module->title }}</p>
                </a>
                <ol class="mt-5 space-y-0.5 border-l border-line">
                    @foreach ($module->lessons as $item)
                        @php
                            $current = $item->slug === $lesson->slug;
                            $done = in_array($item->slug, $completedLessons, true);
                        @endphp
                        <li>
                            <a href="{{ route('lesson.show', [$module->slug, $item->slug]) }}"
                               @class([
                                   '-ml-px flex items-start gap-2 border-l-2 py-1.5 pl-4 text-sm leading-snug',
                                   'border-accent font-medium text-ink' => $current,
                                   'border-transparent text-muted hover:border-line-strong hover:text-ink' => ! $current,
                               ])
                               @if ($current) aria-current="page" @endif>
                                <span class="w-4 shrink-0 text-xs {{ $done ? 'text-accent' : 'text-muted' }}">{{ $done ? '✓' : $item->position }}</span>
                                <span>{{ $item->title }}</span>
                            </a>
                        </li>
                    @endforeach
                    @if ($hasQuiz)
                        <li>
                            <a href="{{ route('quiz.show', $module->slug) }}" class="-ml-px flex items-start gap-2 border-l-2 border-transparent py-1.5 pl-4 text-sm text-muted hover:border-line-strong hover:text-ink">
                                <span class="w-4 shrink-0 text-xs text-muted">T</span>
                                <span>Hoofdstuktoets</span>
                            </a>
                        </li>
                    @endif
                </ol>
            </div>
        </aside>

        {{-- Les --}}
        <article class="min-w-0 max-w-3xl" data-read-aloud>
            <header class="mb-10">
                <p class="eyebrow">Les {{ $lesson->position }} van {{ $module->lessons->count() }} · {{ $lesson->kindLabel() }}</p>
                <h1 class="page-title mt-2">{{ $lesson->title }}</h1>
                @if ($rendered['subtitle'])
                    <p class="mt-2 font-serif text-xl leading-snug text-ink-soft">{!! $markdown->inline($rendered['subtitle']) !!}</p>
                @endif
            </header>

            <details class="card mb-8 scroll-mt-24 p-4 text-sm" data-read-skip id="notitie" x-data="lessonNote" x-init="saved = @js((bool) $note); if (location.hash === '#notitie') $el.open = true" @if(session('note_saved') || $errors->has('body')) open @endif>
                <summary class="cursor-pointer font-medium text-ink">Notitie en bladwijzer <span class="badge ml-2" x-cloak x-show="saved">Bewaard</span></summary>
                <form action="{{ route('lesson.note', [$module->slug, $lesson->slug]) }}" method="post" class="mt-4"
                      @submit.prevent="save($el)" @input="dirty = true; message = ''"
                      @beforeunload.window="if (dirty) { $event.preventDefault(); $event.returnValue = true }">
                    @csrf
                    <fieldset :disabled="busy" class="min-w-0">
                        <label class="flex items-center gap-2"><input type="checkbox" name="bookmarked" value="1" @checked($note?->bookmarked)> Bewaar deze les als bladwijzer</label>
                        <label for="note-body" class="mt-4 block">Mijn notitie</label>
                        <textarea id="note-body" class="input mt-2 h-auto" rows="5" name="body" maxlength="10000" placeholder="Wat wil je onthouden?">{{ old('body', $note?->body) }}</textarea>
                        @error('body') <p class="text-danger">{{ $message }}</p> @enderror
                        <div class="mt-3 flex flex-wrap items-center gap-3">
                            <button class="btn btn-primary">Opslaan</button>
                            <a class="link" href="{{ route('study.saved') }}">Alles wat je hebt bewaard</a>
                            <span role="status" x-text="message || (dirty ? 'Nog niet opgeslagen' : '')">{{ session('note_saved') ? 'Opgeslagen.' : '' }}</span>
                        </div>
                        <p class="mt-3 text-xs text-muted">Maak het veld leeg en sla op om je notitie te verwijderen. Je kunt de bladwijzer apart aan- of uitzetten.</p>
                    </fieldset>
                </form>
            </details>

            <div class="prose-content">
                {!! $rendered['html'] !!}
            </div>

            <footer class="mt-16 border-t border-line pt-8">
                <form method="post" action="{{ route('lesson.complete', [$module->slug, $lesson->slug]) }}" class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    @csrf
                    <div>
                        @if ($previous)
                            <a href="{{ route('lesson.show', [$module->slug, $previous->slug]) }}" class="text-sm text-muted hover:text-ink">← {{ $previous->title }}</a>
                        @endif
                    </div>
                    <button type="submit" class="btn btn-primary">
                        @if ($next)
                            Gelezen – naar „{{ $next->title }}” <span aria-hidden="true">→</span>
                        @elseif ($hasQuiz)
                            Gelezen – naar de hoofdstuktoets <span aria-hidden="true">→</span>
                        @else
                            Les afronden
                        @endif
                    </button>
                </form>
            </footer>
        </article>

        {{-- Op deze pagina --}}
        @if (count($rendered['toc']) > 1)
            <aside class="hidden xl:block" aria-label="Op deze pagina">
                <div class="sticky top-24">
                    <p class="eyebrow">Op deze pagina</p>
                    <ul class="mt-3 space-y-1.5 text-sm">
                        @foreach ($rendered['toc'] as $item)
                            <li @class(['pl-3' => $item['level'] === 3])>
                                <a href="#{{ $item['id'] }}" class="text-muted hover:text-ink">{{ $item['title'] }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </aside>
        @endif
    </div>
@endsection
