<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class NewsFlashRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'text' => ['required', 'string', 'max:160'],
            'url' => ['nullable', 'string', 'url:http,https', 'max:255'],
            'starts_on' => ['required', 'date'],
            'ends_on' => ['nullable', 'date', 'after_or_equal:starts_on'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'text.required' => 'Écrivez le message à afficher.',
            'url.url' => 'Cette adresse n’est pas valide. Elle commence par https://',
            'starts_on.*' => 'Indiquez le premier jour d’affichage.',
            'ends_on.after_or_equal' => 'Le dernier jour doit suivre le premier.',
            'ends_on.*' => 'Cette date n’est pas valide.',
            'max' => 'Ce champ ne peut pas dépasser :max caractères.',
        ];
    }
}
