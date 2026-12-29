<?php

namespace App\Models;

use App\Enums\DocumentCategory;
use App\Support\Uploads;
use Database\Factories\DocumentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * A document without a file is listed as available on request.
 */
#[Fillable(['title', 'category', 'year', 'path'])]
class Document extends Model
{
    /** @use HasFactory<DocumentFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category' => DocumentCategory::class,
            'year' => 'integer',
        ];
    }

    /**
     * The publication highlighted on the home page and in the library.
     */
    public static function latestPublication(): ?self
    {
        return self::query()
            ->where('category', DocumentCategory::Publications)
            ->whereNotNull('path')
            ->orderByDesc('year')
            ->orderByDesc('id')
            ->first();
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function newest(Builder $query): void
    {
        $query->orderByDesc('year')->orderBy('id');
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function search(Builder $query, string $term): void
    {
        $query->where('title', 'like', '%'.$term.'%');
    }

    public function icon(): string
    {
        return match ($this->extension()) {
            '' => 'fa-file-lines',
            'pdf' => 'fa-file-pdf',
            'doc', 'docx' => 'fa-file-word',
            'xls', 'xlsx' => 'fa-file-excel',
            'jpg', 'jpeg', 'png' => 'fa-file-image',
            default => 'fa-file',
        };
    }

    public function fileType(): string
    {
        return match ($this->extension()) {
            'doc', 'docx' => 'Word',
            'xls', 'xlsx' => 'Excel',
            'jpg', 'jpeg', 'png' => 'Image',
            default => strtoupper($this->extension()),
        };
    }

    private function extension(): string
    {
        return strtolower(pathinfo((string) $this->path, PATHINFO_EXTENSION));
    }

    /**
     * @return Attribute<string|null, never>
     */
    protected function fileUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => Uploads::url($this->path));
    }
}
