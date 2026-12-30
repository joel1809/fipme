<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

/**
 * For the models that an administrator puts in order, with their "position" column.
 */
trait HasPosition
{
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
     * All the records are numbered again, so that a deleted one leaves no gap.
     */
    public function moveTo(int $position): void
    {
        DB::transaction(function () use ($position): void {
            $records = self::query()->ordered()->get()->except($this->id);
            $records->splice($position - 1, 0, [$this]);
            $records->each(fn (self $record, int $index): bool => $record->update(['position' => $index + 1]));
        });
    }
}
