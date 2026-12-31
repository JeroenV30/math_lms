@extends('layouts.app', ['title' => 'Toets gewijzigd'])

@section('content')
    <div class="container-page max-w-2xl pt-20">
        <h1 class="page-title">Deze toets is al ingeleverd of gewijzigd</h1>
        <p class="mt-3 text-ink-soft">Je inzending is niet opnieuw beoordeeld. De eerdere score blijft staan.</p>
        <a class="btn btn-primary mt-6" href="{{ url()->current() }}">Open de actuele toets</a>
    </div>
@endsection
