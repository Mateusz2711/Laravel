<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProjectController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});


Route::get('/projecten', [ProjectController::class, 'index']);


Route::get(
'/projecten/aanbevolen',
[ProjectController::class, 'aanbevolen']
);


Route::get('/profiel', function () {
    return view('profiel', [
        'naam' => 'Mateo',
        'opleiding' => 'Software Developer',
        'leerjaar' => 6,
        'beschikbaar' => false
    ]);
});