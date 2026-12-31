@props(['domain', 'domains', 'hasCourse', 'reviewCount'])
@php
    $links = [
        ['course.index', 'Cursus', ['course.*', 'module.*', 'lesson.*', 'quiz.*']],
        ['practice.index', 'Oefenen', ['practice.*']],
        ['review.index', 'Herhalen'.($reviewCount ? " ($reviewCount)" : ''), ['review.*']],
        ['progress.index', 'Voortgang', ['progress.*']],
    ];
    $library = [];
    if ($hasCourse) {
        $course = app(\App\Services\ContentService::class);
        $library = array_filter([
            'history.index' => $course->timeline()->isNotEmpty() ? 'Tijdlijn' : null,
            'people.index' => $course->people()->isNotEmpty() ? $course->label('people') : null,
            'glossary' => $course->glossary()->isNotEmpty() ? 'Woordenlijst' : null,
            'formulas' => $course->formulas()->isNotEmpty() ? 'Formulebibliotheek' : null,
        ]);
    }
@endphp
<nav class="course-nav" aria-label="Menu {{ $domain['name'] }}" x-data="{ panel: '' }"
     @keydown.escape="if (panel) { $refs[panel].focus(); panel = '' }"
     @focusout="if (!$el.contains($event.relatedTarget)) panel = ''" @click.outside="panel = ''">
    <div class="wide-page">
        <div class="course-row">
            <button type="button" x-ref="switcher" @click="panel = panel === 'switcher' ? '' : 'switcher'"
                    :aria-expanded="panel === 'switcher'" aria-controls="switcher" class="menu-toggle course-name">
                <x-domain-sign :domain="$domain" size="sm" inherit />{{ $domain['name'] }}
            </button>
            <div id="switcher" x-cloak :hidden="panel !== 'switcher'" class="nav-panel">
                @foreach ($domains as $item)
                    <a href="{{ route('domains.show', $item['id']) }}" @if ($item['id'] === $domain['id']) aria-current="true" @endif>
                        <x-domain-sign :domain="$item" size="sm" />{{ $item['name'] }}
                    </a>
                @endforeach
            </div>
            <a href="{{ route('domains.show', $domain['id']) }}" @if(request()->routeIs('domains.show')) aria-current="page" @endif>Overzicht</a>
            @if ($hasCourse)
                @foreach ($links as [$route, $label, $patterns])
                    <a href="{{ route($route) }}" @if(request()->routeIs(...$patterns)) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
                @if ($library)
                    <button type="button" class="menu-toggle" x-ref="library" @click="panel = panel === 'library' ? '' : 'library'"
                            :aria-expanded="panel === 'library'" aria-controls="library"
                            @if(request()->routeIs('history.*', 'people.*', 'glossary', 'formulas')) aria-current="true" @endif>Naslag</button>
                    <div class="nav-panel" id="library" x-cloak :hidden="panel !== 'library'">
                        @foreach ($library as $route => $label)
                            <a href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    </div>
</nav>
