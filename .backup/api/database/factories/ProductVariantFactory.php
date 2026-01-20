<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductVariant>
 */
class ProductVariantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'key' => fake()->word(),
            'value' => fake()->word(),
        ];
    }

    /**
     * Indicate that model is active
     */
    public function order(): static
    {
        return $this->state(fn(array $attributes) => [
            'order' => fake()->randomDigit(),
        ]);
    }
}
