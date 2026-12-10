<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
@extends('layouts.app')
@section('title', 'Beheersysteem Circuleather ')
@section('content')
    <h1>Beheersysteem Circuleather</h1>
    <h2>{{ $project['naam'] }}</h2>
    <p>{{ $project['beschrijving'] }}</p>
    <p>Programmeertaal: {{ $project['taal'] }}</p>
@endsection


</body>
</html>