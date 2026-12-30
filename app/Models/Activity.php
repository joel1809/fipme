<?php

namespace App\Models;

use App\Enums\ActivityIcon;
use App\Models\Concerns\HasPosition;
use Database\Factories\ActivityFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Something the federation does all year round, such as its workshops. An event has a date, an activity has none.
 */
#[Fillable(['title', 'text', 'icon', 'position', 'is_visible'])]
class Activity extends Model
{
    /** @use HasFactory<ActivityFactory> */
    use HasFactory, HasPosition;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'icon' => ActivityIcon::class,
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
}
