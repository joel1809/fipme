<?php

return [

    'name' => 'FIPME',
    'legal_name' => 'Fédération Ivoirienne des Petites et Moyennes Entreprises',
    'slogan' => 'Ensemble, pour un objectif fédérateur.',
    'description' => 'La FIPME rassemble, représente et accompagne les petites et moyennes entreprises de Côte d’Ivoire depuis 1995.',
    'founded_year' => 1995,

    /*
    |--------------------------------------------------------------------------
    | Site WordPress d'origine
    |--------------------------------------------------------------------------
    |
    | Les documents (PDF, formulaires) sont servis depuis « uploads_url ». Après
    | copie du dossier wp-content/uploads dans public/, il suffit de faire
    | pointer FIPME_UPLOADS_URL vers le nouveau domaine.
    |
    */

    'legacy_url' => env('FIPME_LEGACY_URL', 'https://fipme.ci'),
    'uploads_url' => env('FIPME_UPLOADS_URL', 'https://fipme.ci/wp-content/uploads'),

    'contact' => [
        'recipient' => env('FIPME_CONTACT_EMAIL', 'secretariat@fipme.ci'),
        'email' => 'secretariat@fipme.ci',
        'phone' => '+225 27 22 40 42 32',
        'address' => 'Cocody 2-Plateaux Vallons',
        'postal_box' => '06 BP 212 Abidjan 06',
        'hours' => 'Lundi – vendredi : 8h00 – 17h30',
        'closed' => 'Samedi – dimanche : fermé',
        'map_query' => 'Cocody 2 Plateaux Vallons, Abidjan',
    ],

    /*
    |--------------------------------------------------------------------------
    | Réseaux sociaux
    |--------------------------------------------------------------------------
    |
    | Adresses de départ : celles enregistrées dans l'administration les
    | remplacent.
    |
    */

    'social' => [
        'facebook' => 'https://www.facebook.com/FipmeDigital',
        'x' => 'https://twitter.com/FFipme',
        'linkedin' => 'https://www.linkedin.com/in/f%C3%A9d%C3%A9ration-ivoirienne-des-pme-fipme-0b40b3209/',
        'youtube' => 'https://www.youtube.com/channel/UCfS3cGc7txwiIiuXEQhV-Lw',
        'instagram' => 'https://www.instagram.com/f.i.p.m.e/',
    ],

    'stats' => [
        ['value' => 30, 'label' => 'Secteurs d’activités'],
        ['value' => 45, 'label' => 'Représentations régionales'],
        ['value' => 522, 'label' => 'Associations et organisations professionnelles'],
    ],

    'navigation' => [
        ['label' => 'La FIPME', 'children' => [
            ['label' => 'Présentation', 'route' => 'about'],
            ['label' => 'Mot du président', 'route' => 'president.message'],
            ['label' => 'Nos missions', 'route' => 'missions'],
            ['label' => 'Gouvernance', 'route' => 'governance'],
            ['label' => 'Historique des présidents', 'route' => 'presidents'],
        ]],
        ['label' => 'Réseau', 'children' => [
            ['label' => 'Nos représentations', 'route' => 'representations'],
            ['label' => 'Nos commissions', 'route' => 'commissions'],
            ['label' => 'Secteurs d’activités', 'route' => 'sectors'],
            ['label' => 'Organisations membres', 'route' => 'members'],
        ]],
        ['label' => 'Actualités', 'children' => [
            ['label' => 'Toutes les actualités', 'route' => 'articles.index'],
            ['label' => 'Nos événements', 'route' => 'events'],
            ['label' => 'Web TV', 'route' => 'videos'],
            ['label' => 'Galerie photos et vidéos', 'route' => 'gallery'],
        ]],
        ['label' => 'Ressources', 'children' => [
            ['label' => 'Bibliothèque documentaire', 'route' => 'library'],
            ['label' => 'Offres d’emploi', 'route' => 'jobs'],
            ['label' => 'Projet INSER-PHARM', 'route' => 'projects.inser-pharm'],
        ]],
        ['label' => 'Adhérer', 'children' => [
            ['label' => 'Associations', 'route' => 'membership.associations'],
            ['label' => 'Entreprises', 'route' => 'membership.companies'],
        ]],
        ['label' => 'Contact', 'route' => 'contact.create'],
    ],

];
