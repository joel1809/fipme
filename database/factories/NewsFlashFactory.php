<?php

namespace Database\Factories;

use App\Models\NewsFlash;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<NewsFlash>
 */
class NewsFlashFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'text' => fake()->sentence(8),
            'url' => null,
            'starts_on' => today()->subWeek(),
            'ends_on' => null,
        ];
    }

    public function scheduled(): static
    {
        return $this->state(fn (): array => ['starts_on' => today()->addDay()]);
    }

    public function ended(): static
    {
        return $this->state(fn (): array => ['ends_on' => today()->subDay()]);
    }
}
