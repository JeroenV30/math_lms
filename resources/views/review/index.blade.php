@extends('layouts.app', ['title' => 'Herhalen'])

@section('content')
    <x-page-header title="Vandaag herhalen"
                   intro="Door gespreid te herhalen houd je de stof vast. Je oefent de onderwerpen die aan de beurt zijn. De zwakste komen eerst.">
        @if ($dueTopics->isNotEmpty())
            <ul class="mt-5 grid gap-4 sm:grid-cols-2" aria-label="Onderwerpen die aan de beurt zijn">
                @foreach ($dueTopics as $topic)
                    <li><x-mastery-bar :label="$content->topicLabel($topic->topic)" :score="$topic->score" /></li>
                @endforeach
            </ul>
        @endif
    </x-page-header>

    <div class="container-page mt-10 *:max-w-3xl">
        <div class="space-y-5">
            @forelse ($items as $item)
                @php $module = $content->getModule($item['exercise']->moduleId); @endphp
                <div>
                    <p class="mb-2 text-xs text-muted">
                        <span class="font-semibold tracking-wide text-ink">Herhalingsvraag – module {{ $module->id }}</span>
                        – {{ $module->title }}
                        – {{ ['weak' => 'zwak onderwerp', 'normal' => 'normale herhaling'][$item['reason']] }}
                    </p>
                    @include('exercises.card', ['exercise' => $item['exercise'], 'context' => 'review', 'state' => null])
                </div>
            @empty
                <div class="card p-6">
                    <p class="font-serif text-lg text-ink">Niets te herhalen op dit moment.</p>
                    <p class="mt-2 text-sm text-muted">
                        @if ($nextReview)
                            Het volgende onderwerp ({{ $content->topicLabel($nextReview->topic) }}) is {{ $nextReview->next_review_at->locale('nl')->diffForHumans() }} weer aan de beurt.
                        @else
                            Zodra je oefeningen maakt, plant het systeem herhalingen in.
                        @endif
                    </p>
                    <a href="{{ route('practice.index') }}" class="btn btn-secondary mt-5">Vrij oefenen</a>
                </div>
            @endforelse
        </div>

        @if ($items->isNotEmpty())
            <p class="mt-8 text-sm text-muted">Goed beantwoorde herhalingsvragen verdwijnen voor vandaag uit deze lijst. <a href="{{ route('review.index') }}" class="link">Lijst verversen</a></p>
        @endif
    </div>
@endsection
