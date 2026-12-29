<?php

namespace App\Enums;

enum ArticleCategory: string
{
    case Federation = 'vie-de-la-federation';
    case PublicPolicy = 'politiques-publiques';
    case Partnership = 'partenariats';
    case Training = 'formation';
    case International = 'international';
    case Entrepreneurship = 'entrepreneuriat';

    public function label(): string
    {
        return match ($this) {
            self::Federation => 'Vie de la fédération',
            self::PublicPolicy => 'Politiques publiques',
            self::Partnership => 'Partenariats',
            self::Training => 'Formation',
            self::International => 'International',
            self::Entrepreneurship => 'Entrepreneuriat',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Federation => 'fa-people-group',
            self::PublicPolicy => 'fa-landmark',
            self::Partnership => 'fa-handshake',
            self::Training => 'fa-graduation-cap',
            self::International => 'fa-earth-africa',
            self::Entrepreneurship => 'fa-rocket-launch',
        };
    }
}
