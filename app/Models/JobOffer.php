<?php

namespace App\Models;

use App\Enums\JobOfferStatus;
use App\Support\Uploads;
use Carbon\CarbonInterface;
use Database\Factories\JobOfferFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'organization', 'published_on', 'closes_on', 'path'])]
class JobOffer extends Model
{
    /** @use HasFactory<JobOfferFactory> */
    use HasFactory;

    /**
     * An offer without a deadline stays open this long.
     */
    public const int MONTHS_WITHOUT_DEADLINE = 6;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_on' => 'date',
            'closes_on' => 'date',
        ];
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('published_on', '<=', today());
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function withStatus(Builder $query, JobOfferStatus $status): void
    {
        $oldestWithoutDeadline = today()->subMonths(self::MONTHS_WITHOUT_DEADLINE);

        match ($status) {
            JobOfferStatus::Scheduled => $query->where('published_on', '>', today()),
            JobOfferStatus::Open => $query->published()->where(fn (Builder $query) => $query
                ->where('closes_on', '>=', today())
                ->orWhere(fn (Builder $query) => $query->whereNull('closes_on')->where('published_on', '>=', $oldestWithoutDeadline))),
            JobOfferStatus::Closed => $query->published()->where(fn (Builder $query) => $query
                ->where('closes_on', '<', today())
                ->orWhere(fn (Builder $query) => $query->whereNull('closes_on')->where('published_on', '<', $oldestWithoutDeadline))),
        };
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function newest(Builder $query): void
    {
        $query->orderByDesc('published_on')->orderBy('id');
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function search(Builder $query, string $term): void
    {
        $query->whereAny(['title', 'organization'], 'like', '%'.$term.'%');
    }

    public function status(): JobOfferStatus
    {
        return match (true) {
            $this->published_on->greaterThan(today()) => JobOfferStatus::Scheduled,
            $this->isPastDeadline() => JobOfferStatus::Closed,
            default => JobOfferStatus::Open,
        };
    }

    private function isPastDeadline(): bool
    {
        return $this->closes_on
            ? $this->closes_on->lessThan(today())
            : $this->published_on->lessThan(today()->subMonths(self::MONTHS_WITHOUT_DEADLINE));
    }

    /**
     * @return Attribute<string, never>
     */
    protected function publishedDate(): Attribute
    {
        return Attribute::get(fn (): string => $this->frenchDate($this->published_on));
    }

    /**
     * @return Attribute<string|null, never>
     */
    protected function closingDate(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->closes_on ? $this->frenchDate($this->closes_on) : null);
    }

    /**
     * @return Attribute<string|null, never>
     */
    protected function fileUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => Uploads::url($this->path));
    }

    private function frenchDate(CarbonInterface $date): string
    {
        return $date->locale('fr')->isoFormat('D MMMM YYYY');
    }
}
