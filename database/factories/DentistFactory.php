<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DentistFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'specialization' => fake()->regexify('[A-Za-z0-9]{100}'),
            'phone' => fake()->phoneNumber(),
        ];
    }
}
