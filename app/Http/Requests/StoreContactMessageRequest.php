<?php

namespace App\Http\Requests;

use App\Enums\ContactSubject;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreContactMessageRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $needsOrganization = (bool) $this->enum('subject', ContactSubject::class)?->requiresOrganization();

        return [
            'subject' => ['required', Rule::enum(ContactSubject::class)],
            'name' => ['required', 'string', 'max:120'],
            'organization' => [Rule::requiredIf($needsOrganization), 'nullable', 'string', 'max:160'],
            'email' => ['required', 'string', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9 +().-]{8,}$/'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'website' => ['prohibited'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'subject.*' => 'Choisissez l’objet de votre demande.',
            'name.required' => 'Indiquez votre nom.',
            'organization.required' => 'Indiquez le nom de votre association ou de votre entreprise.',
            'email.required' => 'Indiquez votre adresse e-mail.',
            'email.email' => 'Cette adresse e-mail n’est pas valide.',
            'phone.regex' => 'Ce numéro de téléphone n’est pas valide.',
            'message.required' => 'Écrivez votre message.',
            'message.min' => 'Votre message doit compter au moins :min caractères.',
            'website.prohibited' => 'Votre message n’a pas pu être envoyé.',
            'max' => 'Ce champ ne peut pas dépasser :max caractères.',
        ];
    }

    protected function getRedirectUrl(): string
    {
        return parent::getRedirectUrl().'#formulaire';
    }
}
