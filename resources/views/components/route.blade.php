@props(['parts', 'stats', 'current', 'name'])
@php
    $states = ['not_started' => 'Niet begonnen', 'started' => 'Begonnen', 'completed' => 'Afgerond', 'mastered' => 'Beheerst'];
@endphp
<section class="study-route">
    <h2>Je route{{ $name ? ', '.$name : '' }}</h2>
    <p class="text-muted">
        {{ $stats['started'] }} van {{ $stats['total_modules'] }} {{ $stats['total_modules'] === 1 ? 'module' : 'modules' }} gestart.
        @if ($current) De gele kerf geeft aan waar je verder kunt. @endif
    </p>
    <ol class="route-parts">
        @foreach ($parts as $part)
            <li style="--count:{{ $part['modules']->count() }}">
                <div class="route-marks">
                    @foreach ($part['modules'] as $module)
                        @php
                            $status = $stats['modules']->get($module->id)?->status ?? 'not_started';
                            $label = 'Module '.$module->id.' – '.$module->title.' ('.($module->isAvailable() ? $states[$status] : 'In voorbereiding').')';
                        @endphp
                        <a href="{{ route('module.show', $module->slug) }}" class="route-mark" data-status="{{ $status }}"
                           aria-label="{{ $label }}" @if ($module->id === $current) aria-current="step" @endif></a>
                    @endforeach
                </div>
                <a class="hover:underline" href="{{ route('course.index') }}#deel-{{ $part['number'] }}-modules">
                    <strong class="block">{{ $part['title'] }}</strong>
                    <span class="text-muted">Module {{ $part['modules']->first()?->id }}@if ($part['modules']->count() > 1) t/m {{ $part['modules']->last()->id }}@endif</span>
                </a>
            </li>
        @endforeach
    </ol>
    <div class="route-key">
        @foreach ($states as $state => $label)
            <span data-status="{{ $state }}">{{ $label }}</span>
        @endforeach
    </div>
    <p class="mt-4 text-muted">
        {{ $stats['percentage'] > 0 && $stats['percentage'] < 1 ? '<1' : floor($stats['percentage']) }}% doorlopen.
        {{ $stats['read'] }} van {{ $stats['lessons'] }} lessen gelezen en {{ $stats['passed'] }} van {{ $stats['quizzes'] }} toetsen gehaald.
    </p>
</section>
