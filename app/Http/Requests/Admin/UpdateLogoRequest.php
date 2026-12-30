<?php

namespace App\Http\Requests\Admin;

use App\Enums\LogoPlacement;

class UpdateLogoRequest extends UpdateSizesRequest
{
    protected function placements(): string
    {
        return LogoPlacement::class;
    }
}
