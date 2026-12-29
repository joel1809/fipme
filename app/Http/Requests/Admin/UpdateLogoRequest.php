<?php

namespace App\Http\Requests\Admin;

use App\Enums\LogoPlacement;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateLogoRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return collect(LogoPlacement::cases())
            ->mapWithKeys(fn (LogoPlacement $placement): array => [
                $placement->value => ['required', 'integer', 'between:'.$placement->minSize().','.$placement->maxSize()],
            ])
            ->all();
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => 'Indiquez une taille.',
            'integer' => 'Indiquez un nombre entier de pixels.',
            'between' => 'Choisissez une taille entre :min et :max pixels.',
        ];
    }
}
