<?php

namespace App\Http\Requests\Admin;

use App\Support\Uploads;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JobOfferRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'organization' => ['required', 'string', 'max:160'],
            'published_on' => ['required', 'date'],
            'closes_on' => ['nullable', 'date', 'after_or_equal:published_on'],
            'file' => [Rule::requiredIf($this->route('offer') === null), 'nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png', 'max:'.Uploads::maxMegabytes() * 1024],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Indiquez le poste ou l’objet de l’offre.',
            'organization.required' => 'Indiquez qui recrute.',
            'published_on.*' => 'Indiquez la date de publication.',
            'closes_on.after_or_equal' => 'La date limite doit suivre la publication.',
            'closes_on.*' => 'Cette date n’est pas valide.',
            'file.required' => 'Ajoutez le fichier de l’offre.',
            'file.mimes' => 'Choisissez un fichier PDF, Word, JPG ou PNG.',
            'file.*' => 'Ce fichier n’a pas pu être reçu. Il ne doit pas dépasser '.Uploads::maxMegabytes().' Mo.',
            'max' => 'Ce champ ne peut pas dépasser :max caractères.',
        ];
    }
}
