<nav aria-label="Lessen in deze module">
    <a class="lesson-module" href="{{ route('module.show', $module->slug) }}">
        <x-domain-sign :domain="app(\App\Services\DomainService::class)->active()" />
        <span>Module {{ $module->id }}<strong>{{ $module->title }}</strong></span>
    </a>
    <ol class="lesson-stick">
        @foreach ($module->lessons as $item)
            @php $done = in_array($item->slug, $completedLessons, true); @endphp
            <li>
                <a href="{{ route('lesson.show', [$module->slug, $item->slug]) }}"
                   @class(['read' => $done]) @if ($item->slug === $lesson->slug) aria-current="page" @endif>
                    <span class="sr-only">Les {{ $item->position }}{{ $done ? ', gelezen' : '' }}. </span>{{ $item->title }}
                </a>
            </li>
        @endforeach
        @if ($hasQuiz)
            <li><a href="{{ route('quiz.show', $module->slug) }}">Hoofdstuktoets</a></li>
        @endif
    </ol>
</nav>
