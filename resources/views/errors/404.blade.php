@extends('layouts.app', ['title' => 'Niet gevonden'])

@section('content')
    <div class="container-page max-w-2xl pt-20 text-center">
        <p class="font-serif text-6xl text-muted">404</p>
        <h1 class="page-title mt-4">Deze pagina bestaat niet</h1>
        <p class="mt-3 font-serif text-lg text-muted">Controleer het adres of kies een vak op de kaart.</p>
        <a href="{{ route('home') }}" class="btn btn-primary mt-8">Naar de startpagina</a>
        <a href="{{ url('/kaart') }}" class="btn btn-secondary mt-3">Kaart van kennis</a>
    </div>
@endsection
