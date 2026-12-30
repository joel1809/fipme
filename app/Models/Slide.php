<?php

namespace App\Models;

use App\Support\Uploads;
use Database\Factories\SlideFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * A large image with its message, at the top of the home page.
 */
#[Fillable(['subtitle', 'title', 'highlight', 'text', 'button_label', 'url', 'image', 'position', 'is_visible'])]
class Slide extends Model
{
    /** @use HasFactory<SlideFactory> */
    use HasFactory;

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

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderBy('position')->orderBy('id');
    }

    public static function nextPosition(): int
    {
        return (int) self::query()->max('position') + 1;
    }

    /**
     * All the slides are numbered again, so that a deleted one leaves no gap.
     */
    public function moveTo(int $position): void
    {
        DB::transaction(function () use ($position): void {
            $slides = self::query()->ordered()->get()->except($this->id);
            $slides->splice($position - 1, 0, [$this]);
            $slides->each(fn (self $slide, int $index): bool => $slide->update(['position' => $index + 1]));
        });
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
