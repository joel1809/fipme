<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SlideRequest extends FormRequest
{
    /**
     * The link is a page of the site, such as /missions, or a complete address.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'subtitle' => ['nullable', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:60'],
            'highlight' => ['nullable', 'string', 'max:20'],
            'text' => ['nullable', 'string', 'max:200'],
            'button_label' => ['nullable', 'required_with:url', 'string', 'max:30'],
            'url' => ['nullable', 'required_with:button_label', 'string', 'max:255', 'regex:#^(https?://[^\s/]|/(?!/))\S*$#i'],
            'image' => [Rule::requiredIf($this->route('slide') === null), 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_visible' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Donnez un titre au slide.',
            'button_label.required_with' => 'Indiquez le texte du bouton, ou retirez le lien.',
            'url.required_with' => 'Indiquez la page à ouvrir, ou retirez le texte du bouton.',
            'url.regex' => 'Choisissez une page de la liste ou collez une adresse qui commence par https://',
            'image.required' => 'Choisissez l’image du slide.',
            'image.max' => 'L’image ne peut pas dépasser 2 Mo.',
            'image.*' => 'Choisissez une image JPG, PNG ou WebP de 2 Mo au plus.',
            'is_visible.*' => 'Choisissez l’état du slide.',
            'max' => 'Ce champ ne peut pas dépasser :max caractères.',
        ];
    }
}
