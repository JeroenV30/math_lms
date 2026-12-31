@extends('layouts.app', ['title' => $domain['name']])

@section('content')
    @php $target = $stats['continue']; @endphp
    <header @class(['subject-hero', 'practical' => ($domain['section'] ?? '') === 'toepassingen'])>
        <div class="wide-page">
            <x-domain-sign :domain="$domain" size="hero" inherit />
            <h1>{{ $domain['name'] }}</h1>
            <p>{{ $domain['lead'] ?? $domain['description'] }}</p>
            @if ($target)
                @php
                    $module = $target['module'];
                    $lesson = $target['lesson'];
                    $resume = $stats['started'] || $lesson?->position > 1;
                    $url = $lesson ? route('lesson.show', [$module->slug, $lesson->slug])
                        : route($content->hasQuiz($module) ? 'quiz.show' : 'module.show', $module->slug);
                @endphp
                <div class="flex flex-wrap items-center gap-x-5 gap-y-3">
                    <a class="continue-link" href="{{ $url }}">
                        {{ $resume ? 'Verder met '.($lesson?->title ?? ($content->hasQuiz($module) ? 'de hoofdstuktoets' : $module->title)) : 'Start module '.$module->id }}
                    </a>
                    <span>
                        {{ $resume ? 'Module '.$module->id : $module->title }}{{ $lesson ? ($resume ? ', les ' : ' — les ').$lesson->position.' van '.$module->lessons->count() : '' }}
                    </span>
                </div>
            @else
                <a class="continue-link" href="{{ route('course.index') }}">Bekijk de cursus</a>
            @endif
        </div>
    </header>

    <div class="wide-page subject-overview">
        <x-route :name="$name" :parts="$parts" :stats="$stats" :current="$target['module']->id ?? null" />

        <div class="subject-details">
            <div class="study-summary">
                <section>
                    <h2>Vandaag herhalen</h2>
                    @if ($reviewCount)
                        <p>{{ $reviewCount === 1 ? 'Er staat één oefening klaar.' : 'Er staan '.$reviewCount.' oefeningen klaar.' }}</p>
                        <a href="{{ route('review.index') }}" class="btn btn-primary">Start herhaling</a>
                    @else
                        <p>Er staat nu niets klaar. Zodra je oefent, plant Het Leerhuis je herhalingen.</p>
                        <a href="{{ route('practice.index') }}" class="btn btn-primary">Vrij oefenen</a>
                    @endif
                </section>
                <section>
                    <h2>Beheersing</h2>
                    @if ($stats['mastery']->isEmpty())
                        <p>Na je eerste oefeningen zie je hoe goed je elk onderwerp beheerst.</p>
                    @else
                        <div class="my-4 grid gap-3">
                            @foreach ($stats['mastery']->sortBy('score')->take(8) as $topic)
                                <x-mastery-bar :label="$content->topicLabel($topic->topic)" :score="$topic->score" :href="route('practice.show', $topic->topic)" />
                            @endforeach
                        </div>
                    @endif
                    <a class="link" href="{{ route('progress.index') }}">Bekijk je voortgang</a>
                </section>
            </div>
            @if ($people->isNotEmpty())
                <section>
                    <h2>Wie je onderweg tegenkomt</h2>
                    <div class="subject-people">
                        @foreach ($people as $person)
                            <a href="{{ route('people.show', $person['id']) }}">
                                @if (! empty($person['image']))
                                    <span><img src="{{ $person['image'] }}" alt="" loading="lazy"></span>
                                @endif
                                <strong>{{ $person['name'] }}</strong>
                                {{ $person['lived'] ?? '' }}
                            </a>
                        @endforeach
                    </div>
                    <a class="link" href="{{ route('people.index') }}">Alle {{ mb_strtolower($content->label('people')) }}</a>
                </section>
            @endif
        </div>
    </div>
@endsection
