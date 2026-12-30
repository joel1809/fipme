<?php

namespace App\Http\Requests\Admin;

use App\Enums\SocialIconPlacement;
use App\Enums\SocialNetwork;
use Illuminate\Contracts\Validation\ValidationRule;

class UpdateSocialIconsRequest extends UpdateSizesRequest
{
    protected function placements(): string
    {
        return SocialIconPlacement::class;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            ...array_fill_keys(array_column(SocialNetwork::cases(), 'value'), ['nullable', 'string', 'url:http,https', 'max:255']),
            ...parent::rules(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            ...parent::messages(),
            'url' => 'Cette adresse n’est pas valide. Elle commence par https://',
            'max' => 'Ce champ ne peut pas dépasser :max caractères.',
        ];
    }

    /**
     * @return array<string, string|null>
     */
    public function links(): array
    {
        return $this->safe()->only(array_column(SocialNetwork::cases(), 'value'));
    }

    /**
     * @return array<string, int|string>
     */
    public function sizes(): array
    {
        return $this->safe()->only(array_column(SocialIconPlacement::cases(), 'value'));
    }
}
