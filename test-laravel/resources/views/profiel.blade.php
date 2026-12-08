<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
@extends('layouts.app')
@section('title', 'Mijn profiel')
@section('content')
    <h1>{{ $naam }}</h1>
    <p>Opleiding: {{ $opleiding }}</p>
    <p>Leerjaar: {{ $leerjaar }}</p>
    @if ($beschikbaar)
        <p>Beschikbaar voor een project</p>
    @else
        <p>Niet beschikbaar voor een project</p>
    @endif
@endsection
</body>
</html>