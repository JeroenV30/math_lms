@extends('layouts.app', ['title' => 'Instellingen'])

@section('content')
    <x-page-header level="home" title="Instellingen" />

    <div class="container-page mt-10 *:max-w-2xl">
        @if (session('status'))
            <p class="mb-6 rounded-lg bg-success-soft px-4 py-3 text-sm text-success">{{ session('status') }}</p>
        @endif

        <form method="post" action="{{ route('settings.update') }}" class="card p-6">
            @csrf
            <label for="name" class="block text-sm font-semibold text-ink">Je naam</label>
            <p class="mt-1 text-sm text-muted">Je naam verschijnt bij je leerroute op de vakpagina.</p>
            <input id="name" name="name" type="text" value="{{ old('name', $name) }}" maxlength="60" class="input mt-3">
            @error('name') <p class="mt-2 text-sm text-danger">{{ $message }}</p> @enderror
            <label for="weekly_goal" class="mt-6 block text-sm font-semibold text-ink">Weekdoel in lessen</label>
            <p class="mt-1 text-sm text-muted">Kies 1 tot 100 nieuwe lessen per week. Laat leeg om zonder weekdoel te leren.</p>
            <input id="weekly_goal" type="number" min="1" max="100" name="weekly_goal" class="input mt-2 max-w-32" value="{{ old('weekly_goal', $goal) }}">
            @error('weekly_goal') <p class="text-danger">Vul een heel getal van 1 tot 100 in.</p> @enderror

            @if ($hideablePersonal)
                <input type="hidden" name="show_personal" value="0">
                <label class="mt-6 flex items-start gap-3">
                    <input type="checkbox" name="show_personal" value="1" @checked(! $hidePersonal) class="mt-1 accent-[var(--color-accent)]">
                    <span>
                        <span class="block text-sm font-semibold text-ink">Persoonlijke toepassingen tonen</span>
                        <span class="mt-1 block text-sm text-muted">Zet dit uit om de groep Persoonlijk (zoals Beleggen) te verbergen in de navigatie, op de startpagina en in de zoekresultaten, bijvoorbeeld als je de leeromgeving aan iemand anders laat zien. Je voortgang blijft bewaard.</span>
                    </span>
                </label>
            @endif

            <button class="btn btn-primary mt-4">Opslaan</button>
        </form>

        <section class="card mt-6 p-6" aria-labelledby="voice-title" x-data="voiceSettings()">
            <p id="voice-title" class="text-sm font-semibold text-ink">Voorlezen</p>
            <p class="mt-1 text-sm text-muted">Kies ‘Lees voor’ bovenaan een les om de tekst en formules te beluisteren. De beschikbare stemmen hangen af van je browser.</p>
            <template x-if="supported">
                <div>
                    <label for="voice" class="mt-4 block text-sm text-ink">Stem</label>
                    <select id="voice" class="input mt-2 block" x-model="voiceURI" @change="save()" x-show="voices.length">
                        <template x-for="voice in voices" :key="voice.uri">
                            <option :value="voice.uri" x-text="voice.label" :selected="voice.uri === voiceURI"></option>
                        </template>
                    </select>
                    <p x-show="!voices.length" class="mt-2 text-sm text-warning">Geen Nederlandse stem gevonden. Voeg er een toe via Windows-instellingen › Tijd en taal › Spraak, of gebruik Microsoft Edge.</p>
                    <label for="rate" class="mt-4 block text-sm text-ink">Tempo: <span x-text="String(rate).replace('.', ',') + '×'"></span></label>
                    <input id="rate" type="range" min="0.7" max="1.6" step="0.05" x-model.number="rate" @change="save()" class="mt-2 w-full max-w-xs accent-[var(--color-accent)]">
                    <div class="mt-4">
                        <button type="button" class="btn btn-secondary" @click="test()">Probeer de stem</button>
                    </div>
                </div>
            </template>
            <p x-show="!supported" class="mt-3 text-sm text-warning">Deze browser ondersteunt geen voorlezen.</p>
        </section>

        <section class="card mt-6 p-6" aria-labelledby="backup-title">
            <p id="backup-title" class="text-sm font-semibold text-ink">Back-up van je voortgang</p>
            <p class="mt-1 text-sm text-muted">Al je leerdata staat in één lokaal databasebestand. Bewaar af en toe een back-up, bijvoorbeeld voordat je de applicatie bijwerkt of naar een andere computer gaat. De cursusinhoud zit er niet in.</p>

            @if ($courses->sum('attempts') + $courses->sum('lessons') > 0)
                <ul class="mt-4 space-y-1 text-sm text-ink-soft">
                    @foreach ($courses->filter(fn ($c) => $c['attempts'] + $c['lessons'] > 0) as $course)
                        <li><span class="text-ink">{{ $course['name'] }}</span>: {{ $course['lessons'] }} {{ $course['lessons'] === 1 ? 'les' : 'lessen' }} gelezen, {{ $course['attempts'] }} {{ $course['attempts'] === 1 ? 'poging' : 'pogingen' }}</li>
                    @endforeach
                </ul>
            @endif

            <a href="{{ route('settings.export') }}" class="btn btn-secondary mt-4">Back-up downloaden</a>

            <form method="post" action="{{ route('settings.import') }}" enctype="multipart/form-data" class="mt-6 border-t border-line pt-5">
                @csrf
                <label for="backup" class="block text-sm text-ink">Back-up terugzetten</label>
                <div class="mt-2 flex flex-wrap items-center gap-3" x-data="{ file: '' }">
                    <input id="backup" name="backup" type="file" accept="application/json,.json" class="peer sr-only" @change="file = $el.files[0]?.name || ''">
                    <label for="backup" class="btn btn-secondary cursor-pointer peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2">Bestand kiezen</label>
                    <span class="text-sm text-muted" role="status" x-text="file || 'Geen bestand gekozen'">Geen bestand gekozen</span>
                </div>
                @error('backup') <p class="mt-2 text-sm text-danger">{{ $message }}</p> @enderror
                <label class="mt-3 flex items-start gap-2 text-sm text-ink-soft">
                    <input type="checkbox" name="replace" value="1" class="mt-1">
                    <span>Ik begrijp dat dit mijn voortgang, notities en bladwijzers in alle domeinen vervangt. Bij een oude back-up zonder notitieboek blijven notities en bladwijzers behouden.</span>
                </label>
                @error('replace') <p class="mt-2 text-sm text-danger">{{ $message }}</p> @enderror
                <button class="btn btn-secondary mt-4">Terugzetten</button>
            </form>
        </section>

        <form method="post" action="{{ route('settings.reset') }}" class="card mt-6 border-danger/25 p-6">
            @csrf
            <p class="text-sm font-semibold text-danger">Voortgang wissen</p>
            <p class="mt-1 text-sm text-muted">Wist pogingen, gelezen lessen, toetsscores en beheersing. De cursusinhoud, notities en bladwijzers blijven staan. Download eerst een back-up als je twijfelt.</p>
            <label for="course" class="mt-4 block text-sm text-ink">Welke voortgang?</label>
            <select id="course" name="course" class="input mt-2 block max-w-xs">
                <option value="">Alle domeinen</option>
                @foreach ($courses as $course)
                    <option value="{{ $course['id'] }}" @selected(old('course') === $course['id'])>{{ $course['name'] }}</option>
                @endforeach
            </select>
            @error('course') <p class="mt-2 text-sm text-danger">{{ $message }}</p> @enderror
            <label for="confirm" class="mt-4 block text-sm text-ink">Typ <strong>WISSEN</strong> om te bevestigen</label>
            <input id="confirm" name="confirm" type="text" autocomplete="off" class="input mt-2 block max-w-xs">
            @error('confirm') <p class="mt-2 text-sm text-danger">{{ $message }}</p> @enderror
            <button class="btn mt-4 bg-[#a72828] text-white hover:bg-[#872020]">Wissen</button>
        </form>
    </div>
@endsection
