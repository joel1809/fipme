<?php

namespace Database\Factories;

use App\Models\Slide;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Slide>
 */
class SlideFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'subtitle' => fake()->words(3, true),
            'title' => fake()->words(4, true),
            'highlight' => fake()->word(),
            'text' => fake()->sentence(),
            'button_label' => 'En savoir plus',
            'url' => '/missions',
            'image' => 'slides/'.fake()->unique()->slug(2).'.webp',
            'position' => fn (): int => Slide::nextPosition(),
            'is_visible' => true,
        ];
    }

    public function hidden(): static
    {
        return $this->state(fn (): array => ['is_visible' => false]);
    }
}
