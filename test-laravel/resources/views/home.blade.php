<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
</head>
<body>
    @extends('layouts.app')
    @section('title', 'Homepagina')
    @section('content')
<h1>Welkom op mijn website</h1>

<p>Hieronder staan drie projecten waaraan ik heb gewerkt</p>
<div>
 <a href="/projecten">Bekijk mijn projecten</a>
</div>
<p>Hieronder staat een korte beschrijving over mijzelf</p>
<div>
 <a href="/profiel">Profiel</a>
</div>

    @endsection
</body>
</html>