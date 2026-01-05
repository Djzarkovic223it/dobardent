<?php

namespace Database\Factories;

use App\Models\Dentist;
use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

class AppointmentFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'scheduled_at' => fake()->dateTime(),
            'status' => fake()->randomElement(["scheduled","arrived","completed","canceled"]),
            'notes' => fake()->text(),
            'paid_at' => fake()->dateTime(),
            'patient_id' => Patient::factory(),
            'dentist_id' => Dentist::factory(),
        ];
    }
}
