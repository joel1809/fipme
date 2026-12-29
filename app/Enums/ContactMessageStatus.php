<?php

namespace App\Enums;

enum ContactMessageStatus: string
{
    case Unread = 'non-lu';
    case Read = 'lu';
    case Handled = 'traite';

    public function label(): string
    {
        return match ($this) {
            self::Unread => 'Non lu',
            self::Read => 'À traiter',
            self::Handled => 'Traité',
        };
    }

    public function badge(): string
    {
        return match ($this) {
            self::Unread => 'status-warning',
            self::Read => 'status-muted',
            self::Handled => 'status-success',
        };
    }
}
