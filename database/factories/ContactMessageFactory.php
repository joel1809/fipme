<?php

namespace Database\Factories;

use App\Enums\ContactSubject;
use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContactMessage>
 */
class ContactMessageFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'subject' => ContactSubject::General,
            'name' => fake()->name(),
            'organization' => fake()->company(),
            'email' => fake()->safeEmail(),
            'phone' => '+225 07 00 00 00 00',
            'message' => fake()->paragraph(),
        ];
    }

    public function read(): static
    {
        return $this->state(fn (): array => ['read_at' => now()]);
    }

    public function handled(): static
    {
        return $this->state(fn (): array => ['read_at' => now(), 'handled_at' => now()]);
    }
}
