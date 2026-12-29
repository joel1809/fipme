<?php

namespace App\Http\Requests\Admin;

use App\Models\Document;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EventRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:160'],
            'starts_on' => ['nullable', 'required_with:ends_on', 'date', 'after_or_equal:1995-01-01', 'before:2100-01-01'],
            'ends_on' => ['nullable', 'date', 'after_or_equal:starts_on', 'before:2100-01-01'],
            'year' => ['nullable', 'required_without:starts_on', 'integer', 'between:1995,2099'],
            'place' => ['nullable', 'string', 'max:160'],
            'text' => ['nullable', 'string', 'max:500'],
            'url' => ['nullable', 'string', 'url:http,https', 'max:255'],
            'document_id' => ['nullable', Rule::exists(Document::class, 'id')->whereNotNull('path')],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Donnez un nom à l’événement.',
            'starts_on.required_with' => 'Indiquez aussi le premier jour.',
            'starts_on.*' => 'Cette date n’est pas valide.',
            'ends_on.after_or_equal' => 'Le dernier jour doit suivre le premier.',
            'ends_on.*' => 'Cette date n’est pas valide.',
            'year.required_without' => 'Sans jour précis, indiquez au moins l’année.',
            'year.*' => 'Indiquez une année entre 1995 et 2099.',
            'url.url' => 'Cette adresse n’est pas valide. Elle commence par https://',
            'document_id.*' => 'Choisissez un document de la liste.',
            'max' => 'Ce champ ne peut pas dépasser :max caractères.',
        ];
    }

    /**
     * Exact days always win over the year typed next to them.
     *
     * @return array<string, mixed>
     */
    public function eventAttributes(): array
    {
        return [
            ...$this->validated(),
            'year' => $this->date('starts_on')->year ?? $this->integer('year'),
        ];
    }
}
