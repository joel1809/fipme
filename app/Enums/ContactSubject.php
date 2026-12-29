<?php

namespace App\Enums;

enum ContactSubject: string
{
    case General = 'renseignement';
    case AssociationMembership = 'adhesion-association';
    case CompanyMembership = 'adhesion-entreprise';
    case Partnership = 'partenariat';
    case Press = 'presse';

    public function label(): string
    {
        return match ($this) {
            self::General => 'Demande de renseignements',
            self::AssociationMembership => 'Adhésion d’une association',
            self::CompanyMembership => 'Adhésion d’une entreprise',
            self::Partnership => 'Proposition de partenariat',
            self::Press => 'Presse et médias',
        };
    }

    public function requiresOrganization(): bool
    {
        return in_array($this, [self::AssociationMembership, self::CompanyMembership], true);
    }
}
