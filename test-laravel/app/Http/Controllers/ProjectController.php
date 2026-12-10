<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
$titel = 'Mijn Projecten';
    $projecten = [
        [
            'naam' => 'Website Hempwood',
            'taal' => 'HTML/CSS WORDPRESS',
            'afgerond' => true,
            'link' => '#',
            'beschrijving' => 'Website gemaakt voor een bedrijf dat houten meubels maakt. 
            De website is gemaakt in Wordpress en is volledig responsive.',
        ],
        [
            'naam' => 'Beheersysteem Circuleather',
            'taal' => 'PHP',
            'afgerond' => true,
            'link' => '#',
            'beschrijving' => 'Beheersysteem voor het beheren van de operaties van Circuleather.
             Het systeem is gemaakt in PHP en MySQL. Het systeem slaat de gegevens op 
             in een database en je kan producten beheren en toevoegen. Je kan producten in
             de winkelwagen plaatsen.',
        ],
        [
            'naam' => 'Software for talenten',
            'taal' => 'JavaScript,HTML/CSS',
            'afgerond' => false,
            'link' => '#',
            'beschrijving' => 'Software voor talenten is een project dat ik heb gemaakt voor een schoolproject.
             Het project is gemaakt in JavaScript en HTML/CSS. Het project is nog niet afgerond en is nog in ontwikkeling.',
        ],
        [
            'naam' => 'Webshop Noras flora',
            'taal' => 'HTML/CSS JavaScript',
            'afgerond' => true,
            'link' => '#',
            'beschrijving' => 'Webshop voor een bloemist. De webshop is gemaakt in HTML/CSS en JavaScript.
             De webshop is volledig responsive en heeft een winkelwagen functionaliteit.',
        ],
    ];
     return view('projecten', [
        'titel' => $titel,
        'projecten' => $projecten
    ]);
    }

    public function aanbevolen()
    {   $project =  [
            'naam' => 'Website Hempwood',
            'taal' => 'HTML/CSS WORDPRESS',
            'afgerond' => true,
            'link' => '#',
            'beschrijving' => 'Website gemaakt voor een bedrijf dat houten meubels maakt. 
            De website is gemaakt in Wordpress en is volledig responsive.',
        ];
            return view('projecten.aanbevolen', [
                'project' => $project
            ]);
    }

    public function beheersysteem()
    {
        $project = [
            'naam' => 'Beheersysteem Circuleather',
            'taal' => 'PHP',
            'afgerond' => true,
            'link' => '#',
            'beschrijving' => 'Beheersysteem voor het beheren van de operaties van Circuleather.
             Het systeem is gemaakt in PHP en MySQL. Het systeem slaat de gegevens op 
             in een database en je kan producten beheren en toevoegen. Je kan producten in
             de winkelwagen plaatsen.',
        ];

            return view('projecten.beheersysteem', [
                'project' => $project
            ]);
    }



    public function software()
    {
        $project = [
            'naam' => 'Software for talenten',
            'taal' => 'JavaScript,HTML/CSS',
            'afgerond' => false,
            'link' => '#',
            'beschrijving' => 'Software voor talenten is een project dat ik heb gemaakt voor een schoolproject.
             Het project is gemaakt in JavaScript en HTML/CSS. Het project is nog niet afgerond en is nog in ontwikkeling.',
        ];

            return view('projecten.software', [
                'project' => $project
            ]);
    }
    
    public function webshop()
    {
        $project = [
            'naam' => 'Webshop Noras flora',
            'taal' => 'HTML/CSS JavaScript',
            'afgerond' => true,
            'link' => '#',
            'beschrijving' => 'Webshop voor een bloemist. De webshop is gemaakt in HTML/CSS en JavaScript.
             De webshop is volledig responsive en heeft een winkelwagen functionaliteit.',
        ];

            return view('projecten.webshop', [
                'project' => $project
            ]);
    }

}