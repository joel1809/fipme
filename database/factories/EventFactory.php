<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $day = fake()->dateTimeBetween('-3 years', '-1 day');

        return [
            'title' => fake()->sentence(4),
            'year' => (int) $day->format('Y'),
            'starts_on' => $day,
            'ends_on' => null,
            'place' => fake()->city(),
            'text' => fake()->sentence(),
            'url' => null,
            'document_id' => null,
        ];
    }

    public function between(string $startsOn, ?string $endsOn = null): static
    {
        return $this->state(fn (): array => ['year' => (int) substr($startsOn, 0, 4), 'starts_on' => $startsOn, 'ends_on' => $endsOn]);
    }

    public function withoutExactDays(int $year): static
    {
        return $this->state(fn (): array => ['year' => $year, 'starts_on' => null, 'ends_on' => null]);
    }
}
