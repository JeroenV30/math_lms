@extends('layouts.app', ['title' => $quiz['title']])

@inject('markdown', 'App\Services\MarkdownRenderer')

@section('content')
    <x-page-header :eyebrow="'Hoofdstuktoets · '.$questions->count().' vragen'" :title="$quiz['title']"
                   :crumbs="[
                       ['label' => 'Cursus', 'url' => route('course.index')],
                       ['label' => 'Module '.$module->id.' – '.$module->title, 'url' => route('module.show', $module->slug)],
                   ]">
        @if ($quiz['intro'])
            <div class="prose-content mt-4">{!! $markdown->render($quiz['intro']) !!}</div>
        @endif
        <p class="mt-4 text-sm text-muted">
            @if ($retake)
                Dit is een herkansing: je krijgt een nieuwe selectie vragen uit deze module, zonder de vragen van je vorige poging.
            @endif
            Tijdens de toets zijn er geen hints. Na het inleveren zie je per vraag het juiste antwoord en de uitgewerkte oplossing.
            @if ($progress->score !== null)
                Je beste score tot nu toe: <strong class="text-ink">{{ $progress->score }}%</strong>.
            @endif
        </p>
    </x-page-header>

    <div class="container-page mt-10 *:max-w-3xl">
        <form method="post" action="{{ route('quiz.submit', $module->slug) }}" class="space-y-5"
              x-data="quiz(@js(request()->attributes->get('domain')), @js($module->id), @js($revision))"
              @input="changed()" @submit.prevent="submitQuiz()">
            <div class="flex flex-wrap items-center gap-3 text-sm text-muted" x-cloak>
                <span role="status" x-show="restored">Je eerdere antwoorden zijn teruggezet.</span>
                <span x-show="unavailable">Je browser kan dit concept niet bewaren.</span>
                <button type="button" class="link" x-show="restored || answered" @click="resetAnswers()">Wis antwoorden</button>
            </div>
            <dialog x-ref="warning" aria-labelledby="open-title" aria-describedby="open-details" class="m-auto max-w-md rounded-xl bg-paper p-6 text-ink shadow-lg backdrop:bg-black/50">
                <h2 class="section-title" id="open-title">Nog niet alles beantwoord</h2>
                <p id="open-details" class="my-4">Je hebt nog geen antwoord gegeven bij <span x-text="(missing.length === 1 ? 'vraag ' : 'vragen ') + new Intl.ListFormat('nl').format(missing.map(String))"></span>. Onbeantwoorde vragen tellen als fout voor je score.</p>
                <div class="flex flex-wrap gap-3">
                    <button class="btn btn-primary" type="button" autofocus @click="review()">Terug naar de toets</button>
                    <button class="btn btn-secondary" type="button" @click="submitQuiz(true)">Toch inleveren</button>
                </div>
            </dialog>
            @csrf
            <input type="hidden" name="revision" value="{{ $revision }}">
            @foreach ($questions as $question)
                <section class="exercise">
                    <header class="exercise-head">
                        <span class="exercise-kind">Vraag {{ $loop->iteration }}</span>
                        <span class="sr-only">Niveau {{ $question->difficulty }} van 5</span>
                        <span aria-hidden="true" class="difficulty-marks" title="Niveau {{ $question->difficulty }}">
                            @for ($i = 1; $i <= 5; $i++)
                                <span @class(['on' => $i <= $question->difficulty])></span>
                            @endfor
                        </span>
                    </header>
                    <div class="exercise-body">
                        <div id="q-{{ $question->id }}-prompt">
                            @if ($question->context)
                                <div class="exercise-question mb-3 text-ink-soft">{!! $markdown->render($question->context) !!}</div>
                            @endif
                            <div class="exercise-question">{!! $markdown->render($question->question) !!}</div>
                        </div>
                        @if ($question->isOrder())
                            <div class="mt-4" data-order="answers[{{ $question->id }}][]" data-initial="{{ json_encode($question->shuffledItems(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}"
                                 x-data="quizOrder(@js($question->shuffledItems()))" @restore-order="restore($event.detail)">
                                <x-order-list :items="$question->shuffledItems()" :uid="'q-'.$question->id" :name="'answers['.$question->id.'][]'" />
                            </div>
                        @elseif ($question->isChoice())
                            <fieldset aria-describedby="q-{{ $question->id }}-prompt" class="mt-4 space-y-2">
                                <legend class="sr-only">Antwoord op vraag {{ $loop->iteration }}</legend>
                                @foreach ($question->shuffledChoices() as $choice)
                                    <label class="choice">
                                        <input type="radio" name="answers[{{ $question->id }}]" value="{{ $choice }}" class="choice-input"
                                               @checked(old('answers.'.$question->id) === $choice)>
                                        <span>{!! $markdown->inline($choice) !!}</span>
                                    </label>
                                @endforeach
                            </fieldset>
                        @elseif ($question->isMultiple())
                            <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2">
                                @foreach ($question->parts() as $i => $part)
                                    <div class="flex max-w-full flex-wrap items-center gap-2">
                                        <label for="q-{{ $question->id }}-{{ $i }}" class="font-serif text-ink">{{ $part['label'] }} =</label>
                                        <input aria-describedby="q-{{ $question->id }}-prompt{{ ! empty($part['unit']) ? ' '.'q-'.$question->id.'-unit-'.$i : '' }}" id="q-{{ $question->id }}-{{ $i }}" type="text" name="answers[{{ $question->id }}][{{ $part['label'] }}]"
                                               inputmode="{{ $question->inputMode($part['type'] ?? 'numeric') }}" autocomplete="off" spellcheck="false"
                                               class="input w-32 tabular-nums" placeholder="{{ $question->placeholder($part['type'] ?? 'numeric') }}">
                                        @if (! empty($part['unit']))
                                            <span id="q-{{ $question->id }}-unit-{{ $i }}" class="text-sm text-muted">{{ $part['unit'] }}</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                        <div class="mt-4 flex flex-wrap items-center gap-2">
                            @if ($question->unit === '€')
                                <span id="q-{{ $question->id }}-unit" class="text-muted">€</span>
                            @endif
                            <label for="q-{{ $question->id }}" class="sr-only">Antwoord op vraag {{ $loop->iteration }}</label>
                            <input aria-describedby="q-{{ $question->id }}-prompt{{ ! empty($question->unit) ? ' '.'q-'.$question->id.'-unit' : '' }}" id="q-{{ $question->id }}" type="text" name="answers[{{ $question->id }}]" value="{{ old('answers.'.$question->id) }}"
                                   inputmode="{{ $question->inputMode() }}" autocomplete="off" spellcheck="false"
                                   class="input {{ $question->inputWidth() === 'w-56' ? 'w-56' : 'w-44' }} tabular-nums" placeholder="{{ $question->placeholder() }}">
                            @if ($question->unit && $question->unit !== '€')
                                <span id="q-{{ $question->id }}-unit" class="text-sm text-muted">{{ $question->unit }}</span>
                            @endif
                        </div>
                        @endif
                    </div>
                </section>
            @endforeach

            <div class="sticky bottom-0 -mx-4 flex items-center justify-between gap-4 border-t border-line bg-paper/95 px-4 py-4 backdrop-blur sm:mx-0 sm:rounded-xl sm:border">
                <p class="text-sm text-muted"><span class="font-medium text-ink tabular-nums" x-text="answered">0</span> van {{ $questions->count() }} beantwoord</p>
                <button type="submit" class="btn btn-primary" :disabled="submitting">Toets inleveren</button>
            </div>
        </form>
    </div>
@endsection
