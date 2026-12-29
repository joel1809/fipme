<?php

namespace App\Http\Requests\Admin;

use App\Enums\ArticleCategory;
use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Support\ArticleHtml;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Routing\Route as RegisteredRoute;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ArticleRequest extends FormRequest
{
    /**
     * An empty address is built from the title, and the text is reduced to safe markup.
     */
    protected function prepareForValidation(): void
    {
        $slug = $this->string('slug')->trim()->lower();

        if ($slug->isEmpty()) {
            $slug = $this->string('title')->slug()->limit(180, '')->trim('-');
        }

        $this->merge([
            'slug' => $slug->toString(),
            'body' => ArticleHtml::sanitize($this->string('body')->toString()) ?: null,
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'slug' => [
                'bail', 'required', 'string', 'max:200', 'regex:/^[a-z0-9]+(?:-+[a-z0-9]+)*$/',
                Rule::unique(Article::class)->ignore($this->route('article')),
                function (string $attribute, mixed $value, Closure $fail): void {
                    if ($this->isUsedByAnotherPage($value)) {
                        $fail('Cette adresse est déjà celle d’une page du site. Choisissez-en une autre.');
                    }
                },
            ],
            'category' => ['required', Rule::enum(ArticleCategory::class)],
            'excerpt' => ['required', 'string', 'max:300'],
            'body' => [Rule::requiredIf($this->needsBody()), 'nullable', 'string', 'max:100000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['boolean'],
            'status' => ['required', Rule::enum(ArticleStatus::class)->only([ArticleStatus::Draft, ArticleStatus::Published])],
            'published_at' => ['nullable', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Donnez un titre à l’article.',
            'slug.required' => 'Indiquez l’adresse de l’article.',
            'slug.regex' => 'L’adresse ne peut contenir que des lettres sans accent, des chiffres et des tirets.',
            'slug.unique' => 'Un autre article utilise déjà cette adresse.',
            'category.*' => 'Choisissez une rubrique.',
            'excerpt.required' => 'Écrivez un résumé.',
            'body.required' => 'Écrivez le texte de l’article pour le publier, ou gardez-le en brouillon.',
            'image.max' => 'L’image ne peut pas dépasser 2 Mo.',
            'image.*' => 'Choisissez une image JPG, PNG ou WebP de 2 Mo au plus.',
            'status.*' => 'Choisissez l’état de l’article.',
            'published_at.*' => 'Cette date n’est pas valide.',
            'max' => 'Ce champ ne peut pas dépasser :max caractères.',
        ];
    }

    /**
     * A draft has no date. A published article without a date is dated now.
     *
     * @return array<string, mixed>
     */
    public function articleAttributes(): array
    {
        $isDraft = $this->enum('status', ArticleStatus::class) === ArticleStatus::Draft;

        return [
            ...$this->safe()->only(['title', 'slug', 'category', 'excerpt', 'body']),
            'published_at' => $isDraft ? null : ($this->date('published_at') ?? now()),
        ];
    }

    private function needsBody(): bool
    {
        return $this->enum('status', ArticleStatus::class) === ArticleStatus::Published
            && ! $this->route('article')?->isOnFormerSiteOnly();
    }

    /**
     * Articles live at the root of the site, next to the pages and the public folders.
     */
    private function isUsedByAnotherPage(string $slug): bool
    {
        return file_exists(public_path($slug))
            || collect(Route::getRoutes()->getRoutes())->contains(fn (RegisteredRoute $route): bool => Str::before($route->uri(), '/') === $slug);
    }
}
