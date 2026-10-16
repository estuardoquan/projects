<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Address>
 */
class AddressFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'city' => fake()->city(),
            'country' => fake()->country(),
            'line_1' => fake()->streetAddress(),
            'state' => fake()->state(),
        ];
    }

    /**
     * Indicate that model has line_2
     */
    public function line_2(): static
    {
        return $this->state(fn(array $attributes) => [
            'line_2' => fake()->secondaryAddress(),
        ]);
    }

    /**
     * Indicate that model has zip_code
     */
    public function zip_code(): static
    {
        return $this->state(fn(array $attributes) => [
            'zip_code' => fake()->postcode(),
        ]);
    }
}
