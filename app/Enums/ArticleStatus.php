<?php

namespace App\Enums;

enum ArticleStatus: string
{
    case Draft = 'brouillon';
    case Scheduled = 'programme';
    case Published = 'publie';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Brouillon',
            self::Scheduled => 'Programmé',
            self::Published => 'Publié',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Draft => 'status-muted',
            self::Scheduled => 'status-warning',
            self::Published => 'status-success',
        };
    }
}
