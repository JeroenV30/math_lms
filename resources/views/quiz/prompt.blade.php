<div id="q-{{ $question->id }}-prompt">
    @if ($question->context)
        @if (($collapse ?? false) && mb_strlen($question->context) > 280 && ! str_contains($question->context, '!['))
            <details class="mb-3">
                <summary class="cursor-pointer link">Lees de tekst bij deze vraag</summary>
                <div class="exercise-question mt-3 text-ink-soft">{!! $markdown->render($question->context) !!}</div>
            </details>
        @else
            <div class="exercise-question mb-3 text-ink-soft">{!! $markdown->render($question->context) !!}</div>
        @endif
    @endif
    <div class="exercise-question">{!! $markdown->render($question->question) !!}</div>
</div>
