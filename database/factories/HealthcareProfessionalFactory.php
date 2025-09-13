<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\HealthcareProfessional>
 */
class HealthcareProfessionalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $specialties = [
            'Cardiology', 'Dermatology', 'Pediatrics', 'Orthopedics', 'Neurology',
            'Internal Medicine', 'Gynecology', 'Psychiatry', 'Ophthalmology',
            'Emergency Medicine', 'Endocrinology', 'Urology'
        ];

        return [
            'name' => 'Dr. ' . $this->faker->firstName . ' ' . $this->faker->lastName,
            'specialty' => $this->faker->randomElement($specialties),
            'email' => $this->faker->unique()->safeEmail,
            'phone' => $this->faker->phoneNumber,
            'is_active' => true,
        ];
    }
}
