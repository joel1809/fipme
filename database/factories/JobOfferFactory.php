<?php

namespace Database\Factories;

use App\Models\JobOffer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JobOffer>
 */
class JobOfferFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->jobTitle(),
            'organization' => fake()->company(),
            'published_on' => today()->subWeek(),
            'closes_on' => null,
            'path' => '2024/01/'.fake()->unique()->slug(3).'.pdf',
        ];
    }

    public function scheduled(): static
    {
        return $this->state(fn (): array => ['published_on' => today()->addWeek()]);
    }

    public function closed(): static
    {
        return $this->state(fn (): array => ['published_on' => today()->subMonth(), 'closes_on' => today()->subDay()]);
    }
}
