<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * The year is always known. The exact days may be announced later.
 */
#[Fillable(['title', 'year', 'starts_on', 'ends_on', 'place', 'text', 'url', 'document_id'])]
class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'starts_on' => 'date',
            'ends_on' => 'date',
        ];
    }

    /**
     * @return BelongsTo<Document, $this>
     */
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function newest(Builder $query): void
    {
        $query->orderByDesc('year')->orderByDesc('starts_on')->orderByDesc('id');
    }

    /**
     * @param  Builder<self>  $query
     */
    #[Scope]
    protected function search(Builder $query, string $term): void
    {
        $query->whereAny(['title', 'place', 'text'], 'like', '%'.$term.'%');
    }

    /**
     * The next event is highlighted. Without one, the most recent takes its place.
     *
     * @param  Collection<int, self>  $events  Sorted from newest to oldest.
     */
    public static function featuredAmong(Collection $events): ?self
    {
        return $events
            ->filter(fn (self $event): bool => $event->isUpcoming())
            ->sortBy(fn (self $event): int => $event->lastDay()->getTimestamp())
            ->first() ?? $events->first();
    }

    /**
     * Without exact days, the event may take place until the end of its year.
     */
    public function lastDay(): CarbonInterface
    {
        return $this->ends_on ?? $this->starts_on ?? Carbon::create($this->year, 12, 31);
    }

    public function isUpcoming(): bool
    {
        return $this->lastDay()->greaterThanOrEqualTo(today());
    }

    /**
     * The dates as a visitor reads them, such as "28 – 29 juillet 2025".
     *
     * @return Attribute<string, never>
     */
    protected function period(): Attribute
    {
        return Attribute::get(function (): string {
            if ($this->starts_on === null) {
                return (string) $this->year;
            }

            $start = $this->starts_on->locale('fr');
            $end = ($this->ends_on ?? $this->starts_on)->locale('fr');

            $beginning = match (true) {
                $start->isSameDay($end) => '',
                $start->isSameMonth($end) => $start->isoFormat('Do').' – ',
                $start->isSameYear($end) => $start->isoFormat('Do MMMM').' – ',
                default => $start->isoFormat('Do MMMM YYYY').' – ',
            };

            return $beginning.$end->isoFormat('Do MMMM YYYY');
        });
    }
}
