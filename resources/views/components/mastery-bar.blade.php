@props(['label', 'score' => null, 'href' => null])

@php
    $status = match (true) {
        $score === null => 'Nog niet geoefend',
        $score >= config('course.mastered_score') => 'Beheerst',
        $score >= config('course.weak_threshold') => 'Op weg',
        default => 'Nog zwak',
    };
@endphp

<div {{ $attributes->class('grid gap-1.5') }}>
    @if ($href)
        <a href="{{ $href }}" class="link">{{ $label }}</a>
    @else
        <span class="font-semibold">{{ $label }}</span>
    @endif
    <div class="progress-track h-1.5">
        <div class="progress-bar" style="width: {{ $score ?? 0 }}%"></div>
    </div>
    <p class="flex justify-between gap-2 text-sm text-muted tabular-nums">
        {{ $status }} @if ($score !== null)<span>{{ $score }}%</span>@endif
    </p>
</div>
