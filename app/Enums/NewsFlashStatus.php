<?php

namespace App\Enums;

enum NewsFlashStatus: string
{
    case Scheduled = 'programme';
    case Online = 'en-ligne';
    case Ended = 'termine';

    public function label(): string
    {
        return match ($this) {
            self::Scheduled => 'Programmé',
            self::Online => 'En ligne',
            self::Ended => 'Terminé',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Scheduled => 'status-warning',
            self::Online => 'status-success',
            self::Ended => 'status-muted',
        };
    }
}
