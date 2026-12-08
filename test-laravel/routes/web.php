<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', function () {
    return view('home');
});


Route::get('/projecten', function () {
    $titel = 'Mijn Projecten';
    $projecten = [
        [
            'naam' => 'Website Hempwood',
            'taal' => 'HTML/CSS WORDPRESS',
            'afgerond' => true,
            'link' => '#',
            'omschrijving' => 'Website gemaakt voor een bedrijf dat houten meubels maakt. 
            De website is gemaakt in Wordpress en is volledig responsive.',
        ],
        [
            'naam' => 'Beheersysteem Circuleather',
            'taal' => 'PHP',
            'afgerond' => true,
            'link' => '#',
            'omschrijving' => 'Beheersysteem voor het beheren van de operaties van Circuleather.
             Het systeem is gemaakt in PHP en MySQL. Het systeem slaat de gegevens op 
             in een database en je kan producten beheren en toevoegen. Je kan producten in
             de winkelwagen plaatsen.',
        ],
        [
            'naam' => 'Software for talenten',
            'taal' => 'JavaScript,HTML/CSS',
            'afgerond' => false,
            'link' => '#',
            'omschrijving' => 'Software voor talenten is een project dat ik heb gemaakt voor een schoolproject.
             Het project is gemaakt in JavaScript en HTML/CSS. Het project is nog niet afgerond en is nog in ontwikkeling.',
        ],
        [
            'naam' => 'Webshop Noras flora',
            'taal' => 'HTML/CSS JavaScript',
            'afgerond' => true,
            'link' => '#',
            'omschrijving' => 'Webshop voor een bloemist. De webshop is gemaakt in HTML/CSS en JavaScript.
             De webshop is volledig responsive en heeft een winkelwagen functionaliteit.',
        ],
    ];
    return view('projecten', [
        'titel' => $titel,
        'projecten' => $projecten
    ]);
});


Route::get('/profiel', function () {
    return view('profiel', [
        'naam' => 'Mateo',
        'opleiding' => 'Software Developer',
        'leerjaar' => 6,
        'beschikbaar' => false
    ]);
});