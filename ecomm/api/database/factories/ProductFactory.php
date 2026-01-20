<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Products>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string,mixed>
     */
    public function definition(): array
    {
        return [
            'description' => fake()->paragraph(),
            'name' => fake()->words(2, true),
            'slug' => fake()->unique()->slug()
        ];
    }

    /**
     * Indicate that model is active
     */
    public function active(): static
    {
        return $this->state(fn(array $attributes) => [
            'active' => true,
        ]);
    }

    /**
     * Indicate that model has multiplier
     */
    public function multiplier(): static
    {
        return $this->state(fn(array $attributes) => [
            'multiplier' => fake()->randomDigitNotNull(),
        ]);
    }
}
