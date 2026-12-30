<?php

namespace App\Enums;

/**
 * The icons offered for an activity. Each value is the name of the icon in Font Awesome.
 */
enum ActivityIcon: string
{
    case Event = 'fa-calendar-star';
    case Region = 'fa-map-location-dot';
    case Training = 'fa-chalkboard-user';
    case Caravan = 'fa-van-shuttle';
    case Funding = 'fa-coins';
    case Meeting = 'fa-people-group';
    case Partnership = 'fa-handshake';
    case Conference = 'fa-microphone';
    case Contest = 'fa-trophy';
    case Award = 'fa-award';
    case Diploma = 'fa-graduation-cap';
    case Employment = 'fa-briefcase';
    case Company = 'fa-building';
    case Trade = 'fa-store';
    case Industry = 'fa-industry';
    case Agriculture = 'fa-seedling';
    case Digital = 'fa-laptop';
    case Innovation = 'fa-lightbulb';
    case Growth = 'fa-chart-line';
    case International = 'fa-globe';
    case Law = 'fa-scale-balanced';
    case Campaign = 'fa-bullhorn';
    case Publication = 'fa-book-open';
    case Solidarity = 'fa-heart';

    public function label(): string
    {
        return match ($this) {
            self::Event => 'Événement',
            self::Region => 'Régions',
            self::Training => 'Formation',
            self::Caravan => 'Caravane',
            self::Funding => 'Financement',
            self::Meeting => 'Rencontre',
            self::Partnership => 'Partenariat',
            self::Conference => 'Conférence',
            self::Contest => 'Concours',
            self::Award => 'Distinction',
            self::Diploma => 'Diplôme',
            self::Employment => 'Emploi',
            self::Company => 'Entreprise',
            self::Trade => 'Commerce',
            self::Industry => 'Industrie',
            self::Agriculture => 'Agriculture',
            self::Digital => 'Numérique',
            self::Innovation => 'Innovation',
            self::Growth => 'Croissance',
            self::International => 'International',
            self::Law => 'Droit',
            self::Campaign => 'Campagne',
            self::Publication => 'Publication',
            self::Solidarity => 'Solidarité',
        };
    }
}
