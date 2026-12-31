@extends('layouts.app', ['title' => $lesson->title.' · Module '.$module->id])

@inject('markdown', 'App\Services\MarkdownRenderer')

@section('content')
    <div data-lesson="{{ $lesson->slug }}" data-visit-seconds="{{ config('course.lesson_visit_seconds') }}"
         data-visit="{{ route('lesson.visit', [$module->slug, $lesson->slug]) }}"
         class="wide-page lesson-layout">
        <aside class="lesson-side">
            @include('lesson.modules')
        </aside>

        <article class="min-w-0" data-read-aloud>
            <header class="lesson-title">
                <h1>{{ $lesson->title }}</h1>
                <x-read-aloud />
                <details class="lesson-mobile" data-read-skip>
                    <summary>Les {{ $lesson->position }} van {{ $module->lessons->count() }}</summary>
                    @include('lesson.modules')
                    @include('lesson.contents')
                </details>
                @if ($rendered['subtitle'])
                    <p class="mt-2 font-serif text-xl leading-snug text-ink-soft">{!! $markdown->inline($rendered['subtitle']) !!}</p>
                @endif
            </header>

            <details class="lesson-note mb-6 scroll-mt-24" data-read-skip id="notitie" x-data="lessonNote" x-init="saved = @js((bool) $note); if (location.hash === '#notitie') $el.open = true" @if(session('note_saved') || $errors->has('body')) open @endif>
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
                            <a href="{{ route('lesson.show', [$module->slug, $previous->slug]) }}" class="text-sm text-muted hover:text-ink">{{ $previous->title }}</a>
                        @endif
                    </div>
                    <button type="submit" class="btn btn-primary">
                        @if ($next)
                            Gelezen – naar ‘{{ $next->title }}’
                        @elseif ($hasQuiz)
                            Gelezen – naar de hoofdstuktoets
                        @else
                            Les afronden
                        @endif
                    </button>
                </form>
            </footer>
        </article>

        <aside class="lesson-side">
            @include('lesson.contents')
        </aside>
    </div>
@endsection
