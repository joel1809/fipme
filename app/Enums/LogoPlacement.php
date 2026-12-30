<?php

namespace App\Enums;

/**
 * The places where the logo has its own size. Every size is a width in pixels.
 */
enum LogoPlacement: string implements SizePlacement
{
    case Site = 'site';
    case Sidebar = 'menu';
    case Login = 'connexion';

    public function label(): string
    {
        return match ($this) {
            self::Site => 'Site public',
            self::Sidebar => 'Menu de l’administration',
            self::Login => 'Page de connexion',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Site => 'En haut et en bas de toutes les pages. Sur téléphone et dans la barre verte, il reste un peu plus petit pour laisser la place au menu.',
            self::Sidebar => 'En haut du menu, à gauche de cette page. Quand le menu est réduit, le logo s’adapte à sa largeur.',
            self::Login => 'Au-dessus du formulaire de connexion.',
        };
    }

    public function defaultSize(): int
    {
        return match ($this) {
            self::Site => 56,
            self::Sidebar => 72,
            self::Login => 180,
        };
    }

    public function minSize(): int
    {
        return match ($this) {
            self::Site, self::Sidebar => 40,
            self::Login => 80,
        };
    }

    public function maxSize(): int
    {
        return match ($this) {
            self::Site => 120,
            self::Sidebar => 140,
            self::Login => 280,
        };
    }

    public function settingName(): string
    {
        return 'logo_size.'.$this->value;
    }
}
