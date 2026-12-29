<?php

namespace Database\Factories;

use App\Enums\DocumentCategory;
use App\Models\Document;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Document>
 */
class DocumentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(5),
            'category' => fake()->randomElement(DocumentCategory::cases()),
            'year' => fake()->numberBetween(2015, 2026),
            'path' => '2024/01/'.fake()->unique()->slug(3).'.pdf',
        ];
    }

    public function onRequest(): static
    {
        return $this->state(fn (): array => ['path' => null]);
    }
}
