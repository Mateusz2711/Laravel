<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>
<body>
@extends('layouts.app')
@section('title', 'Mijn Projecten')
@section('content')


    <h1>{{ $titel }}</h1>
<!-- Toont de gegevens van elk project in de lijst $projecten -->
@forelse ($projecten as $project)
    <article>
        <h2>{{ $project['naam'] }}</h2>
        <p>Programmeertaal: {{ $project['taal'] }}</p>
        <p>Omschrijving: {{ $project['omschrijving'] }}</p>
        <p>link:{{ $project['link'] }}</p>
        @if ($project['afgerond'])
            <p>Status: afgerond</p>
        @else
            <p>Status: bezig</p>
        @endif
    </article>
    @empty
    <p>Er zijn geen projecten beschikbaar.</p>
@endforelse

@endsection

</body>
</html>