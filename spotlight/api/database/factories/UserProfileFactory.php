<?php

namespace Database\Factories;

use App\Casts\Location;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AppModelsUserProfile>
 */
class UserProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $phone = [
            'area_code' => '502',
            'number' => '52038003',
        ];

        $location = [
            'address' => fake()->address(),
            'lat' => fake()->latitude(),
            'long' => fake()->longitude(),
        ];

        return [
            'firstname' => fake()->firstName(),
            'lastname' => fake()->lastName(),
            'phone' => $phone,
            'location' => $location,
        ];
    }
}
