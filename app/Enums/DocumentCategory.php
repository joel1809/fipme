<?php

namespace App\Enums;

/**
 * The library page follows the order of the cases.
 */
enum DocumentCategory: string
{
    case Publications = 'publications';
    case FoundingTexts = 'textes-fondateurs';
    case Assemblies = 'assemblees-generales';
    case Audits = 'rapports-audit';
    case Taxation = 'fiscalite';
    case Other = 'autres';

    public function label(): string
    {
        return match ($this) {
            self::Publications => 'Publications',
            self::FoundingTexts => 'Textes fondateurs',
            self::Assemblies => 'Assemblées générales',
            self::Audits => 'Rapports d’audit',
            self::Taxation => 'Fiscalité',
            self::Other => 'Autres documents',
        };
    }
}
