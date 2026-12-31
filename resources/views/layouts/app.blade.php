<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title.' · ' : '' }}{{ $site['name'] }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    {{-- Thema vóór het eerste beeld zetten (geen witte flits): opgeslagen keuze, anders de systeeminstelling. --}}
    <script>
        (function () {
            var dark = false;
            try {
                var saved = localStorage.getItem('theme');
                dark = saved ? saved === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
            } catch (e) {}
            document.documentElement.dataset.theme = dark ? 'dark' : 'light';
        })();
    </script>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
@php
    $currentDomain = app(\App\Services\DomainService::class)->active();
    $hasCourse = app(\App\Services\CourseRegistry::class)->currentId() !== null;
    $color = $currentDomain['color'] ?? '#12443A';
@endphp
<body class="min-h-screen bg-paper" style="--vak:{{ $color }};{{ \App\Services\ContrastColor::variables($color) }}">
    <a class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:bg-ink focus:p-3 focus:text-paper" href="#main">Naar de inhoud</a>
    <x-site-header :site="$site" :scope="$hasCourse ? $currentDomain['name'] : null" />
    @if ($currentDomain)
        <x-course-nav :domain="$currentDomain" :domains="$knowledgeDomains" :has-course="$hasCourse" :review-count="$reviewCount" />
    @endif

    <main id="main" tabindex="-1">
        @yield('content')
    </main>

    <footer class="wide-page mt-20 flex flex-wrap justify-between gap-5 border-t border-line py-8 text-sm text-muted">
        <p>{{ $site['name'] }} &mdash; {{ $site['tagline'] }}</p>
        <div class="flex flex-wrap gap-5">
            <a href="{{ route('home') }}">Start</a>
            <a href="{{ route('domains.index') }}">Kaart van kennis</a>
            <a href="{{ route('applications.index') }}">Toepassingen</a>
            <a href="{{ route('settings.edit') }}">Instellingen</a>
        </div>
    </footer>

    {{-- Voorleesbalk --}}
    <div x-data="reader()" x-cloak x-show="open" x-transition.opacity data-reader-bar
         @reader-toggle.window="open ? close() : start()"
         x-effect="$dispatch('reader-state', { open })"
         class="fixed inset-x-0 bottom-4 z-50 flex justify-center px-4">
        <div class="relative flex items-center gap-1 rounded-2xl border border-line bg-paper/95 p-1.5 shadow-lg backdrop-blur" role="region" aria-label="Voorlezen">
            <button type="button" class="btn btn-ghost px-2.5" @click="previous()" title="Vorige alinea" aria-label="Vorige alinea">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M5 4.5h2v11H5zM16 4.5v11l-8-5.5z"/></svg>
            </button>
            <button type="button" class="btn btn-primary h-10 w-10 justify-center rounded-full p-0" @click="toggle()" :title="playing ? 'Pauzeren' : 'Verder lezen'" :aria-label="playing ? 'Pauzeren' : 'Verder lezen'">
                <svg x-show="!playing" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.5 4.5v11l9-5.5z"/></svg>
                <svg x-show="playing" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><rect x="5.5" y="4.5" width="3" height="11" rx="1"/><rect x="11.5" y="4.5" width="3" height="11" rx="1"/></svg>
            </button>
            <button type="button" class="btn btn-ghost px-2.5" @click="nextBlock()" title="Volgende alinea" aria-label="Volgende alinea">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M13 4.5h2v11h-2zM4 4.5v11l8-5.5z"/></svg>
            </button>
            <span class="hidden w-16 text-center text-xs text-muted tabular-nums sm:inline" x-text="progress"></span>
            <label class="sr-only" for="reader-rate">Tempo</label>
            <select id="reader-rate" class="rounded-md border border-line bg-paper px-1.5 py-1 text-sm text-ink" :value="rate" @change="setRate($event.target.value)" title="Tempo">
                @foreach (['0.8', '0.9', '1', '1.1', '1.2', '1.35', '1.5'] as $rate)
                    <option value="{{ $rate }}">{{ str_replace('.', ',', $rate) }}×</option>
                @endforeach
            </select>
            <button type="button" class="btn btn-ghost px-2.5" @click="showSettings = !showSettings" :aria-expanded="showSettings" title="Stem en instellingen" aria-label="Stem en instellingen">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M3 6h8M15 6h2M3 14h2M9 14h8" stroke-linecap="round"/><circle cx="13" cy="6" r="2"/><circle cx="7" cy="14" r="2"/></svg>
            </button>
            <button type="button" class="btn btn-ghost px-2.5" @click="close()" title="Stoppen (Esc)" aria-label="Voorlezen stoppen">
                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m5 5 10 10M15 5 5 15" stroke-linecap="round"/></svg>
            </button>

            <div x-show="showSettings" x-transition.opacity @click.outside="showSettings = false"
                 class="absolute right-0 bottom-full mb-2 w-80 max-w-[calc(100vw-2rem)] rounded-xl border border-line bg-paper p-4 shadow-lg">
                <label for="reader-voice" class="block text-sm font-semibold text-ink">Stem</label>
                <template x-if="voices.length">
                    <select id="reader-voice" class="input mt-2 text-sm" :value="voiceURI" @change="setVoice($event.target.value)">
                        <template x-for="voice in voices" :key="voice.uri">
                            <option :value="voice.uri" x-text="voice.label" :selected="voice.uri === voiceURI"></option>
                        </template>
                    </select>
                </template>
                <p x-show="!voices.length" class="mt-2 text-sm text-warning">Geen Nederlandse stem gevonden. Voeg er een toe via Windows-instellingen › Tijd en taal › Spraak, of gebruik Microsoft Edge.</p>
                <p class="mt-2 text-xs text-muted">Stemmen met ‘natuurlijk’ klinken het prettigst; Microsoft Edge biedt die standaard aan.</p>
                <label class="mt-4 flex items-center gap-2 text-sm text-ink-soft">
                    <input type="checkbox" :checked="follow" @change="setFollow($event.target.checked)">
                    <span>Meescrollen met de tekst</span>
                </label>
                <p class="mt-3 text-xs text-muted">Klik op een alinea om vanaf daar verder te lezen.</p>
            </div>
        </div>
    </div>
</body>
</html>
