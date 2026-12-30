<?php

namespace App\Enums;

use BackedEnum;

/**
 * The places where an element of the site has its own size, in pixels, chosen in the administration.
 */
interface SizePlacement extends BackedEnum
{
    public function label(): string;

    public function description(): string;

    public function defaultSize(): int;

    public function minSize(): int;

    public function maxSize(): int;

    public function settingName(): string;
}
