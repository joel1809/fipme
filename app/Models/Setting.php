<?php

namespace App\Models;

use App\Enums\LogoPlacement;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * A choice made in the administration. A setting that was never saved keeps its default value.
 */
#[Fillable(['name', 'value'])]
class Setting extends Model
{
    public static function logoSize(LogoPlacement $placement): int
    {
        return self::logoSizes()[$placement->value];
    }

    /**
     * @return array<string, int> The width in pixels for each placement.
     */
    public static function logoSizes(): array
    {
        $saved = self::query()
            ->whereIn('name', array_map(fn (LogoPlacement $placement): string => $placement->settingName(), LogoPlacement::cases()))
            ->pluck('value', 'name');

        return collect(LogoPlacement::cases())
            ->mapWithKeys(fn (LogoPlacement $placement): array => [
                $placement->value => (int) ($saved[$placement->settingName()] ?? $placement->defaultSize()),
            ])
            ->all();
    }

    /**
     * @param  array<string, int|string>  $sizes  The width in pixels for each placement.
     */
    public static function saveLogoSizes(array $sizes): void
    {
        $settings = collect($sizes)->map(fn (int|string $size, string $placement): array => [
            'name' => LogoPlacement::from($placement)->settingName(),
            'value' => (string) $size,
        ]);

        self::query()->upsert($settings->values()->all(), 'name', ['value']);
    }
}
