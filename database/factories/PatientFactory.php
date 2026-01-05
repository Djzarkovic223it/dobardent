<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PatientFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'jmbg' => fake()->regexify('[A-Za-z0-9]{13}'),
            'phone' => fake()->phoneNumber(),
        ];
    }
}
