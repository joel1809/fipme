<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdatePasswordRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'current_password.required' => 'Indiquez votre mot de passe actuel.',
            'current_password.current_password' => 'Ce n’est pas votre mot de passe actuel.',
            'password.required' => 'Choisissez un nouveau mot de passe.',
            'password.confirmed' => 'Les deux mots de passe sont différents.',
            'password.min' => 'Le mot de passe doit compter au moins :min caractères.',
            'password.max' => 'Le mot de passe ne peut pas dépasser :max caractères.',
        ];
    }
}
