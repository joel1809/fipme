<?php

namespace App\Models;

use App\Enums\SizePlacement;
use App\Enums\SocialNetwork;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * A choice made in the administration. A setting that was never saved keeps its default value.
 */
#[Fillable(['name', 'value'])]
class Setting extends Model
{
    public static function size(SizePlacement $placement): int
    {
        return self::sizes($placement::class)[$placement->value];
    }

    /**
     * @param  class-string<SizePlacement>  $placements
     * @return array<string, int> The size in pixels for each placement.
     */
    public static function sizes(string $placements): array
    {
        $saved = self::query()
            ->whereIn('name', array_map(fn (SizePlacement $placement): string => $placement->settingName(), $placements::cases()))
            ->pluck('value', 'name');

        return collect($placements::cases())
            ->mapWithKeys(fn (SizePlacement $placement): array => [
                $placement->value => (int) ($saved[$placement->settingName()] ?? $placement->defaultSize()),
            ])
            ->all();
    }

    /**
     * @param  class-string<SizePlacement>  $placements
     * @param  array<string, int|string>  $sizes  The size in pixels for each placement.
     */
    public static function saveSizes(string $placements, array $sizes): void
    {
        $settings = collect($sizes)->map(fn (int|string $size, string $placement): array => [
            'name' => $placements::from($placement)->settingName(),
            'value' => (string) $size,
        ]);

        self::query()->upsert($settings->values()->all(), 'name', ['value']);
    }

    /**
     * @return array<string, string> The address for each social network, empty when the site does not show it.
     */
    public static function socialLinks(): array
    {
        $saved = self::query()
            ->whereIn('name', array_map(fn (SocialNetwork $network): string => $network->settingName(), SocialNetwork::cases()))
            ->pluck('value', 'name');

        return collect(SocialNetwork::cases())
            ->mapWithKeys(fn (SocialNetwork $network): array => [
                $network->value => $saved[$network->settingName()] ?? $network->defaultUrl(),
            ])
            ->all();
    }

    /**
     * @param  array<string, string|null>  $links  The address for each social network, empty to remove it from the site.
     */
    public static function saveSocialLinks(array $links): void
    {
        $settings = collect($links)->map(fn (?string $url, string $network): array => [
            'name' => SocialNetwork::from($network)->settingName(),
            'value' => (string) $url,
        ]);

        self::query()->upsert($settings->values()->all(), 'name', ['value']);
    }
}
