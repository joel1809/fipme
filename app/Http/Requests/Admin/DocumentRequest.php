<?php

namespace App\Http\Requests\Admin;

use App\Enums\DocumentCategory;
use App\Support\Uploads;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DocumentRequest extends FormRequest
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', Rule::enum(DocumentCategory::class)],
            'year' => ['required', 'integer', 'between:1995,'.(now()->year + 1)],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png', 'max:'.Uploads::maxMegabytes() * 1024],
            'remove_file' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Donnez un titre au document.',
            'title.max' => 'Ce champ ne peut pas dépasser :max caractères.',
            'category.*' => 'Choisissez une catégorie.',
            'year.*' => 'Indiquez une année entre 1995 et '.(now()->year + 1).'.',
            'file.mimes' => 'Choisissez un fichier PDF, Word, Excel, JPG ou PNG.',
            'file.*' => 'Ce fichier n’a pas pu être reçu. Il ne doit pas dépasser '.Uploads::maxMegabytes().' Mo.',
        ];
    }
}
