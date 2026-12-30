<?php

namespace App\Models;

use App\Models\Concerns\HasPosition;
use App\Support\Uploads;
use Database\Factories\SlideFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * A large image with its message, at the top of the home page.
 */
#[Fillable(['subtitle', 'title', 'highlight', 'text', 'button_label', 'url', 'image', 'position', 'is_visible'])]
class Slide extends Model
{
    /** @use HasFactory<SlideFactory> */
    use HasFactory, HasPosition;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'is_visible' => 'boolean',
        ];
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function visible(Builder $query): void
    {
        $query->where('is_visible', true);
    }

    public function leadsToAnotherSite(): bool
    {
        return $this->link !== null && parse_url($this->link, PHP_URL_HOST) !== request()->getHost();
    }

    /**
     * A page of the site is saved without the domain name, and stays valid when the site moves.
     *
     * @return Attribute<string|null, never>
     */
    protected function link(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->url === null ? null : url($this->url));
    }

    /**
     * @return Attribute<string|null, never>
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => Uploads::url($this->image));
    }
}
