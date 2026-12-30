<?php

namespace App\Enums;

/**
 * The social networks that the site can link to, in the order of their icons.
 */
enum SocialNetwork: string
{
    case Facebook = 'facebook';
    case X = 'x';
    case LinkedIn = 'linkedin';
    case YouTube = 'youtube';
    case Instagram = 'instagram';
    case TikTok = 'tiktok';
    case WhatsApp = 'whatsapp';

    public function label(): string
    {
        return match ($this) {
            self::Facebook => 'Facebook',
            self::X => 'Twitter / X',
            self::LinkedIn => 'LinkedIn',
            self::YouTube => 'YouTube',
            self::Instagram => 'Instagram',
            self::TikTok => 'TikTok',
            self::WhatsApp => 'WhatsApp',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Facebook => 'fa-facebook-f',
            self::X => 'fa-twitter',
            self::LinkedIn => 'fa-linkedin-in',
            self::YouTube => 'fa-youtube',
            self::Instagram => 'fa-instagram',
            self::TikTok => 'fa-tiktok',
            self::WhatsApp => 'fa-whatsapp',
        };
    }

    public function defaultUrl(): string
    {
        return config('fipme.site.social.'.$this->value, '');
    }

    public function settingName(): string
    {
        return 'social_link.'.$this->value;
    }
}
