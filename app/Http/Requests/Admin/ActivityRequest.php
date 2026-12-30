<?php

namespace App\Http\Requests\Admin;

use App\Enums\ActivityIcon;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ActivityRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:40'],
            'text' => ['required', 'string', 'max:160'],
            'icon' => ['required', Rule::enum(ActivityIcon::class)],
            'is_visible' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Donnez un nom à l’activité.',
            'text.required' => 'Présentez l’activité en une phrase.',
            'icon.*' => 'Choisissez une icône de la liste.',
            'is_visible.*' => 'Choisissez l’état de l’activité.',
            'max' => 'Ce champ ne peut pas dépasser :max caractères.',
        ];
    }
}
