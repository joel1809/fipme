<?php

namespace App\Models;

use App\Enums\ArticleCategory;
use App\Enums\ArticleStatus;
use Database\Factories\ArticleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable(['title', 'slug', 'category', 'excerpt', 'body', 'image', 'published_at'])]
class Article extends Model
{
    /** @use HasFactory<ArticleFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category' => ArticleCategory::class,
            'published_at' => 'datetime',
        ];
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('published_at', '<=', now());
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function withStatus(Builder $query, ArticleStatus $status): void
    {
        match ($status) {
            ArticleStatus::Draft => $query->whereNull('published_at'),
            ArticleStatus::Scheduled => $query->where('published_at', '>', now()),
            ArticleStatus::Published => $query->published(),
        };
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function newest(Builder $query): void
    {
        $query->orderByDesc('published_at')->orderByDesc('id');
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function search(Builder $query, string $term): void
    {
        $query->whereAny(['title', 'excerpt', 'body'], 'like', '%'.$term.'%');
    }

    public function isPublished(): bool
    {
        return $this->published_at !== null && $this->published_at->isPast();
    }

    public function status(): ArticleStatus
    {
        return match (true) {
            $this->published_at === null => ArticleStatus::Draft,
            $this->isPublished() => ArticleStatus::Published,
            default => ArticleStatus::Scheduled,
        };
    }

    /**
     * Imported from the former site without its text: its page links to the original.
     */
    public function isOnFormerSiteOnly(): bool
    {
        return $this->exists && $this->body === null && $this->isPublished();
    }

    /**
     * @return Attribute<string|null, never>
     */
    protected function publishedDate(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->published_at?->locale('fr')->isoFormat('D MMMM YYYY'));
    }

    /**
     * The image is a path relative to wp-content/uploads, shown only once the file exists locally.
     *
     * @return Attribute<string|null, never>
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            return $this->image && Storage::disk('uploads')->exists($this->image) ? asset('wp-content/uploads/'.$this->image) : null;
        });
    }
}
