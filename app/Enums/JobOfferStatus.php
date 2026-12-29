<?php

namespace App\Enums;

enum JobOfferStatus: string
{
    case Scheduled = 'programmee';
    case Open = 'en-cours';
    case Closed = 'passee';

    public function label(): string
    {
        return match ($this) {
            self::Scheduled => 'Programmée',
            self::Open => 'En cours',
            self::Closed => 'Passée',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Scheduled => 'status-warning',
            self::Open => 'status-success',
            self::Closed => 'status-muted',
        };
    }
}
