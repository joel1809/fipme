<?php

namespace App\Models;

use App\Enums\NewsFlashStatus;
use Carbon\CarbonInterface;
use Database\Factories\NewsFlashFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * A short message of the banner at the top of the site. Without a last day, it stays online.
 */
#[Fillable(['text', 'url', 'starts_on', 'ends_on'])]
class NewsFlash extends Model
{
    /** @use HasFactory<NewsFlashFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_on' => 'date',
            'ends_on' => 'date',
        ];
    }

    /**
     * The messages of the banner. When none is online, the latest article takes their place.
     *
     * @return Collection<int, self>
     */
    public static function forBanner(): Collection
    {
        $flashes = self::query()->withStatus(NewsFlashStatus::Online)->newest()->get();

        if ($flashes->isNotEmpty()) {
            return $flashes;
        }

        return Article::query()->published()->newest()->limit(1)->get()
            ->map(fn (Article $article): self => new self(['text' => $article->title, 'url' => route('articles.show', $article)]));
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function withStatus(Builder $query, NewsFlashStatus $status): void
    {
        match ($status) {
            NewsFlashStatus::Scheduled => $query->where('starts_on', '>', today()),
            NewsFlashStatus::Online => $query->where('starts_on', '<=', today())
                ->where(fn (Builder $query) => $query->whereNull('ends_on')->orWhere('ends_on', '>=', today())),
            NewsFlashStatus::Ended => $query->where('ends_on', '<', today()),
        };
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function newest(Builder $query): void
    {
        $query->orderByDesc('starts_on')->orderByDesc('id');
    }

    public function status(): NewsFlashStatus
    {
        return match (true) {
            $this->starts_on->greaterThan(today()) => NewsFlashStatus::Scheduled,
            $this->ends_on?->lessThan(today()) ?? false => NewsFlashStatus::Ended,
            default => NewsFlashStatus::Online,
        };
    }

    public function leadsToAnotherSite(): bool
    {
        return $this->url !== null && parse_url($this->url, PHP_URL_HOST) !== request()->getHost();
    }

    /**
     * @return Attribute<string, never>
     */
    protected function firstDay(): Attribute
    {
        return Attribute::get(fn (): string => $this->frenchDate($this->starts_on));
    }

    /**
     * @return Attribute<string|null, never>
     */
    protected function lastDay(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->ends_on ? $this->frenchDate($this->ends_on) : null);
    }

    private function frenchDate(CarbonInterface $date): string
    {
        return $date->locale('fr')->isoFormat('D MMMM YYYY');
    }
}
