<?php

namespace App\Enums;

/**
 * The places where the social network icons have their own size: the height of the icon in the orange bar,
 * the diameter of the round buttons everywhere else.
 */
enum SocialIconPlacement: string implements SizePlacement
{
    case TopBar = 'barre';
    case Buttons = 'boutons';

    public function label(): string
    {
        return match ($this) {
            self::TopBar => 'Barre orange en haut du site',
            self::Buttons => 'Boutons ronds',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::TopBar => 'À droite de la barre orange, qui s’agrandit avec les icônes. Elles n’y sont pas affichées sur téléphone et tablette.',
            self::Buttons => 'En bas de toutes les pages, dans le menu latéral et sous les articles, pour le partage.',
        };
    }

    public function defaultSize(): int
    {
        return match ($this) {
            self::TopBar => 24,
            self::Buttons => 44,
        };
    }

    public function minSize(): int
    {
        return match ($this) {
            self::TopBar => 14,
            self::Buttons => 32,
        };
    }

    public function maxSize(): int
    {
        return match ($this) {
            self::TopBar => 40,
            self::Buttons => 72,
        };
    }

    public function settingName(): string
    {
        return 'social_icon_size.'.$this->value;
    }
}
